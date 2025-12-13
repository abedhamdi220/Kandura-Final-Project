<?php

namespace App\Http\Service;

use App\Http\Service\Payment\PaymentFactory;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Design;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;


class OrderService
{
    public function __construct(protected PaymentFactory $paymentFactory) {}
    public function filterOrders(array $filters = [], int $perPage = 10)
    {
        $query = Order::with(['items.design', 'items.size', 'items.selectedOptions', 'customer.profile'])
            ->filter($filters)
            ->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }
    public function handleOrderCreation(array $data, $customer)
    {
        $coupon = $this->validateAndGetCoupon($data['coupon_code'] ?? null, $customer);

        DB::beginTransaction();

        try {
            $shippingCost = config('shop.shipping_cost', 10.00);

            $order = Order::create([
                'customer_id'    => $customer->id,
                'address_id'     => $data['address_id'],
                'note'           => $data['note'] ?? null,
                'status'         => 'pending',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'shipping_cost'  => $shippingCost,
                'designs_total'  => 0,
                'grand_total'    => 0,
                'payment_status' => 'unpaid',
                'coupon_id'      => $coupon?->id,
            ]);

            $designsTotal = $this->processOrderItems($order, $data['items']);

            $discountAmount = 0;
            if ($coupon) {
                $discountAmount = $coupon->calculateDiscount($designsTotal);
                $coupon->increment('quantity');
                CouponUsage::create([
                    'customer_id' => $customer->id,
                    'order_id'    => $order->id,
                    'coupon_id'   => $coupon->id
                ]);
            }
            $subTotal = $designsTotal + $shippingCost;
            $grandTotal = max(0, $subTotal - $discountAmount);

            $order->update([
                'designs_total'   => $designsTotal,
                'grand_total'     => $grandTotal,
                'discount_amount' => $discountAmount,
            ]);

            $paymentStrategy = $this->paymentFactory->make($order->payment_method);
            $paymentResult = $paymentStrategy->pay($order, $customer);

            DB::commit();

            return [
                'order'   => $order->fresh()->load('items.selectedOptions', 'items.design', 'items.size'),
                'payment' => $paymentResult
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function updateOrder(Order $order, array $data): Order
    {
        $shippingCost = $order->shipping_cost ?? 20.00;

        DB::beginTransaction();
        try {
            $order->fill([
                'address_id' => $data['address_id'] ?? $order->address_id,
                'note'       => $data['note'] ?? $order->note,
            ]);

            $designsTotal = $order->designs_total;

            if (isset($data['items'])) {
                $order->items()->delete();
                $designsTotal = $this->processOrderItems($order, $data['items']);
            }

            $discountAmount = 0;
            if ($order->coupon_id) {
                $coupon = Coupon::find($order->coupon_id);

                if ($coupon) {
                    $discountAmount = $coupon->calculateDiscount($designsTotal);
                }
            }

            $order->designs_total   = $designsTotal;
            $order->discount_amount = $discountAmount;
            $order->grand_total     = max(0, ($designsTotal + $shippingCost) - $discountAmount);

            $order->save();

            DB::commit();

            return $order->load('items.selectedOptions', 'items.design', 'items.size');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    public function deleteOrder(Order $order)
    {
        if ($order->coupon_id) {
            $coupon = Coupon::find($order->coupon_id);
            if ($coupon) {
                $coupon->decrement('quantity');
                CouponUsage::where('order_id', $order->id)->delete();
            }
        }
        $order->delete();
    }

    private function processOrderItems(Order $order, array $itemsData)
    {
        $totalPrice = 0;
        foreach ($itemsData as $itemData) {
            $design = Design::findOrFail($itemData['design_id']);

            $unitPrice = $design->total_price;
            $quantity = $itemData['quantity'] ?? 1;
            $lineSubtotal = $unitPrice * $quantity;

            $item = Item::create([
                'order_id' => $order->id,
                'design_id' => $design->id,
                'size_id' => $itemData['size_id'] ?? $design->size_id ?? null,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $lineSubtotal,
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
    private function validateAndGetCoupon(?string $code, $customer)
    {

        if (empty($code)) {
            return null;
        }
        $coupon = Coupon::where('code', $code)->first();
        if (! $coupon) {
            throw ValidationException::withMessages([
                'coupon_code' => 'Invalid coupon code',
            ]);
        }
        $validatedCoupon = $coupon->isValidFor($customer);

        if ($validatedCoupon !== true) {
            throw ValidationException::withMessages([
                'coupon_code' => $validatedCoupon,
            ]);
        }
        return $coupon;
    }
}
