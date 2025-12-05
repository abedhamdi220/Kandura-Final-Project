<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{

    public function index(Request $request)
    {
        $query = Order::with(['customer.profile'])->withCount('items');
        $query->filter($request->all());
        $query->latest();
        $orders = $query->paginate(10);
        $statuses = $orders->pluck('status')->unique()->toArray();

        return view('admin.apps.ecommerce.list', [
            'catName' => 'orders',
            'orders' => $orders,
            'statuses' => $statuses,
            'scrollspy' => 0,
            'simplePage' => 0,
            'title' => 'Orders',
        ]);
    }

    public function show($id)
    {
        $order = Order::with([
            'customer.profile',
            'customer.addresses',
            'items.design.media',
            'items.size',
            'items.selectedOptions'
        ])->findOrFail($id);
     $statuses = $order->pluck('status')->unique()->toArray();

        return view('admin.apps.ecommerce.product', [
            'catName' => 'orders',
            'order' => $order,
            'statuses' => $statuses,
            'scrollspy' => 0,
            'simplePage' => 0,
            'title' => 'Order',
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled,refunded',
            'note'   => 'nullable|string|max:500', 
        ]);

       
        $updateData = [
            'status' => $request->status,
        ];

        if ($request->has('note')) {
            $updateData['note'] = $request->note;
        }
        $order->update($updateData);
        return redirect()->back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'تم نقل الطلب إلى سلة المهملات.');
    }
}
