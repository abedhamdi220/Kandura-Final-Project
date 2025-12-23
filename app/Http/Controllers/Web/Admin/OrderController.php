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
        $statuses = Order::pluck('status')->unique()->toArray();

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
        // تم إضافة reviews.customer و reviews.customer.profile لضمان تحميل بيانات صاحب التقييم
        $order = Order::with([
            'customer.profile',
            'customer.addresses',
            'items.design.media',
            'items.size',
            'items.selectedOptions',
            'reviews.customer',         // Load reviews and their authors
            'reviews.customer.profile'  // Load profile if name is stored there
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
        return redirect()->back()->with('success', 'Status updated successfully');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully');
    }
}