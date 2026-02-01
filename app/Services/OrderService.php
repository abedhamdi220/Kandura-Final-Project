<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Services\Payment\PaymentFactory;
use App\Events\OrderCreated;
use App\Models\Coupon;
use App\Models\Design;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        protected PaymentFactory $paymentFactory,
        protected CouponService $couponService
    ) {}

    public function list(array $filters = [])
    {
        return Order::with(['items.design', 'items.size', 'items.selectedOptions', 'customer.profile', 'reviews'])
            ->filter($filters)
            ->latest()
            ->paginate($filters['per_page'] ?? 10);
    }

    public function handleOrderCreation(array $data, $customer)
    {
        $coupon = null;
        if (!empty($data['coupon_code'])) {
            $coupon = $this->couponService->validate($data['coupon_code'], $customer);
        }

        return DB::transaction(function () use ($data, $customer, $coupon) {
            $shippingCost = config('shop.shipping_cost', 20.00);

            // 2. إنشاء الطلب المبدئي
            $order = Order::create([
                'customer_id'    => $customer->id,
                'address_id'     => $data['address_id'],
                'note'           => $data['note'] ?? null,
                'status'         => OrderStatus::PENDING,
                'payment_method' => $data['payment_method'] ?? PaymentMethod::CASH->value,
                'shipping_cost'  => $shippingCost,
                'designs_total'  => 0, // سيتم التحديث لاحقاً
                'grand_total'    => 0,
                'payment_status' => PaymentStatus::UNPAID,
                'coupon_id'      => $coupon?->id,
            ]);

            // 3. معالجة العناصر وحساب المجموع
            $designsTotal = $this->processOrderItems($order, $data['items']);

            // 4. تطبيق الكوبون وحساب الخصم
            $discountAmount = 0;
            if ($coupon) {
                // نعيد التحقق من صلاحية الكوبون بناءً على إجمالي الطلب (مثلاً: حد أدنى للشراء)
                if ($coupon->min_purchase > 0 && $designsTotal < $coupon->min_purchase) {
                    throw ValidationException::withMessages(['coupon_code' => __('messages.coupon_min_purchase_not_met')]);
                }
                $discountAmount = $this->couponService->apply($coupon, $order, $customer);
            }

            // 5. الحسابات النهائية
            $subTotal = $designsTotal + $shippingCost;
            $grandTotal = max(0, $subTotal - $discountAmount);

            $order->update([
                'designs_total'   => $designsTotal,
                'grand_total'     => $grandTotal,
                'discount_amount' => $discountAmount,
            ]);

            // 6. معالجة الدفع
            // ملاحظة: يجب أن يقوم PaymentStrategy باستدعاء WalletService::payOrder إذا كانت الطريقة محفظة
            $paymentMethodEnum = $order->payment_method instanceof PaymentMethod
                ? $order->payment_method->value
                : $order->payment_method;

            $paymentStrategy = $this->paymentFactory->make($paymentMethodEnum);
            $paymentResult = $paymentStrategy->pay($order, $customer);

            // إطلاق الحدث بعد نجاح كل شيء
            event(new OrderCreated($order));

            return [
                'order'   => $order->fresh()->load('items.selectedOptions', 'items.design', 'items.size', 'reviews'),
                'payment' => $paymentResult
            ];
        });
    }

    public function updateOrder(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            $oldGrandTotal = $order->grand_total;

            $order->fill([
                'address_id' => $data['address_id'] ?? $order->address_id,
                'note'       => $data['note'] ?? $order->note,
            ]);

            $designsTotal = $order->designs_total;

            // تحديث العناصر
            if (isset($data['items'])) {
                // السماح بالتعديل فقط إذا كان الدفع عند الاستلام أو الطلب غير مدفوع
                $isCash = $order->payment_method === PaymentMethod::CASH;
                $isUnpaid = $order->payment_status === PaymentStatus::UNPAID;

                if (!$isCash && !$isUnpaid) {
                    throw new \Exception(__('messages.Cannot update order items for paid orders.'));
                }

                // حذف العناصر القديمة وإعادة إنشائها
                $order->items()->delete();
                $designsTotal = $this->processOrderItems($order, $data['items']);
            }

            // إعادة حساب الكوبون والخصومات
            $discountAmount = 0;
            if ($order->coupon_id) {
                $coupon = Coupon::find($order->coupon_id);
                // يجب التأكد أن الكوبون ما زال صالحاً لهذا المجموع الجديد
                if ($coupon) {
                    // في حالة التعديل، نتحقق فقط من الحساب ولا نزيد عداد الاستخدام مرة أخرى
                    $discountAmount = $this->couponService->calculateOnly($coupon, $designsTotal);
                }
            }

            $order->designs_total   = $designsTotal;
            $order->discount_amount = $discountAmount;
            $order->grand_total     = max(0, ($designsTotal + $order->shipping_cost) - $discountAmount);

            // إذا تغير السعر وأصبح أكبر وكان مدفوعاً، نحوله لغير مدفوع (حالة نادرة للدفع الإلكتروني)
            if ($order->grand_total > $oldGrandTotal && $order->payment_status === PaymentStatus::PAID) {
                $order->payment_status = PaymentStatus::UNPAID;
            }

            $order->save();

            return $order->load('items.selectedOptions', 'items.design', 'items.size', 'reviews');
        });
    }

    public function deleteOrder(Order $order)
    {
        DB::transaction(function () use ($order) {
            $this->couponService->revertUsage($order);
            // إذا كان الدفع بالمحفظة، يجب إعادة الرصيد هنا (اختياري حسب سياسة العمل)
            // if ($order->payment_method === PaymentMethod::WALLET && $order->payment_status === PaymentStatus::PAID) { ... }
            $order->delete();
        });
    }

    private function processOrderItems(Order $order, array $itemsData)
    {
        $totalPrice = 0;
        // تجميع IDs التصاميم لجلبها باستعلام واحد لتحسين الأداء
        $designIds = array_column($itemsData, 'design_id');
        $designs = Design::whereIn('id', $designIds)->get()->keyBy('id');

        foreach ($itemsData as $itemData) {
            $design = $designs->get($itemData['design_id']);

            if (!$design) {
                throw new \Exception(__("Design with ID {$itemData['design_id']} not found."));
            }

            $unitPrice = $design->total_price;
            $quantity = $itemData['quantity'] ?? 1;
            $lineSubtotal = $unitPrice * $quantity;

            $item = Item::create([
                'order_id'   => $order->id,
                'design_id'  => $design->id,
                'size_id'    => $itemData['size_id'] ?? $design->size_id ?? null,
                'quantity'   => $quantity,
                'unit_price' => $unitPrice,
                'subtotal'   => $lineSubtotal,
            ]);

            if (isset($itemData['options']) && !empty($itemData['options'])) {
                $item->selectedOptions()->attach($itemData['options']);
            } else {
                $defaultOptions = $design->options->pluck('id');
                $item->selectedOptions()->attach($defaultOptions);
            }
            $totalPrice += $lineSubtotal;
        }
        return $totalPrice;
    }
}
