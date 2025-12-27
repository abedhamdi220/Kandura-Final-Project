<?php

namespace App\Http\Controllers\Web\Admin;

use App\Events\OrderStatusUpdated;
use App\Models\Order;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Orders\UpdateOrderStatusRequest; 

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer.profile'])->withCount('items');
        $query->filter($request->all());
        $query->latest();
        $orders = $query->paginate(10);

        $statuses = OrderStatus::values();

        return view('admin.apps.ecommerce.list', [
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

        return view('admin.apps.ecommerce.product', [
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
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully');
    }
}