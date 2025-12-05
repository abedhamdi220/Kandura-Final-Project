<?php

namespace App\Http\Service;

use App\Models\Item;
use App\Models\Order;
use App\Models\Design;
use App\Models\OrderDesign;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    public function filterOrders(array $filters = [], int $perPage = 10)
    {
        $query = Order::with(['items.design', 'items.size', 'items.selectedOptions', 'customer.profile', 'address'])
            ->filter($filters)
            ->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }
    public function createOrder(array $data)
    {
        $shippingCost = 20.00;

        DB::beginTransaction();
        try {
            $order = Order::create([
                'customer_id' => Auth::guard('customer')->id(),
                'address_id' => $data['address_id'],
                'note' => $data['note'] ?? null,
                'status' => 'pending',
                'shipping_cost' => $shippingCost,
                'designs_total' => 0,
                'grand_total' => 0,
            ]);
            $designsTotal = $this->procesOrderItems($order, $data['items']);

            $order->update([
                'designs_total' => $designsTotal,
                'grand_total' => $designsTotal + $shippingCost,
            ]);
            DB::commit();
            return $order->load(['items.design', 'items.size', 'items.selectedOptions']);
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
                $designsTotal = $this->procesOrderItems($order, $data['items']);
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

    private function procesOrderItems(Order $order, array $itemsData)
    {
        $totalPrice = 0;
        foreach ($itemsData as $itemData) {
            $design = Design::findOrFail($itemData['design_id']);

            $unitPrice = $design->total_price;
            $quantity = $designData['quantity'] ?? 1;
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
