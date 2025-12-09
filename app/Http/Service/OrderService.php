<?php

namespace App\Http\Service;

use App\Http\Service\Payment\PaymentFactory;
use App\Models\Design;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderService
{  const TAX_RATE = 0.15;
    const SHIPPING_COST = 20.00;
    public function __construct(protected PaymentFactory $paymentFactory){}
    public function filterOrders(array $filters = [], int $perPage = 10)
    {
        $query = Order::with(['items.design', 'items.size', 'items.selectedOptions', 'customer.profile'])
            ->filter($filters)
            ->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }
     public function handleOrderCreation(array $data, $customer)
    {
       
        DB::beginTransaction();
        try {
            $order = Order::create([
                'customer_id' =>  $customer->id,
                'address_id' => $data['address_id'],
                'note' => $data['note'] ?? null,
                'status' => 'pending',
                'payment_method' => $data['payment_method'] ??'cash',
                'shipping_cost' => self::SHIPPING_COST,
                'designs_total' => 0,
                'grand_total' => 0,
                'payment_status' => 'unpaid',
            ]);

            $designsTotal = $this->processOrderItems($order, $data['items']);

            $order->update([
                'designs_total' => $designsTotal,
                'grand_total' => $designsTotal + self::SHIPPING_COST,
            ]);
            $paymentStrategy=$this->paymentFactory->make($order->payment_method);
            $paymentResult=$paymentStrategy->pay($order,$customer);
            DB::commit();
           return [
             'order' => $order->fresh()->load('items.selectedOptions', 'items.design', 'items.size'),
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
            $designsTotal = $order->designs_total;

            $order->fill([
                'address_id' => $data['address_id'] ?? $order->address_id,
                'note' => $data['note'] ?? $order->note,
            ]);

            if (isset($data['items'])) {

                $order->items()->delete();
                $designsTotal = $this->processOrderItems($order, $data['items']);
            }
            $order->designs_total = $designsTotal;
            $order->grand_total = $designsTotal + $shippingCost;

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
        if ($order->status !== 'pending') {
            throw new \Exception('لا يمكن حذف الطلب لأنه قيد التنفيذ أو مكتمل');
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
}
