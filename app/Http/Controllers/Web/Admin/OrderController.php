<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Order;
use App\Enums\OrderStatus;
use App\Services\OrderService;
use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\FilterOrderRequest;
use App\Http\Requests\Order\UpdateOrderStatusRequest;


class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}
     public function index(FilterOrderRequest $request)
    {
        // 1. استلام البيانات المفلترة
        $filters = $request->validated();

        // 2. طلب البيانات من السيرفس (تم نقل منطق الاستعلام للسيرفس)
        $orders = $this->orderService->list($filters);

        $statuses = OrderStatus::values();

        return view('admin.apps.orders.index', [
            'catName'    => 'orders',
            'orders'     => $orders,
            'statuses'   => $statuses,
            'scrollspy'  => 0,
            'simplePage' => 0,
            'title'      => 'Orders',
        ]);
    }

    public function show($id)
    {
        $order = Order::with([
            'customer.profile',
            'customer.addresses',
            'items.design.media',
            'items.size',
            'items.selectedOptions',
            'reviews.customer',
            'reviews.customer.profile'
        ])->findOrFail($id);

        $statuses = OrderStatus::values();

        return view('admin.apps.orders.show', [
            'catName'    => 'orders',
            'order'      => $order,
            'statuses'   => $statuses,
            'scrollspy'  => 0,
            'simplePage' => 0,
            'title'      => 'Order',
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        $order = Order::findOrFail($id);

        $updateData = ['status' => $request->status];

        if ($request->has('note')) {
            $updateData['note'] = $request->note;
        }

        $order->update($updateData);

        OrderStatusUpdated::dispatch($order);

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function destroy($id)
{
    $order = Order::findOrFail($id);
    $this->orderService->deleteOrder($order);

    return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully');
}
}
