<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\FilterOrderRequest;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Http\Service\OrderService;
use App\Models\Order;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
     use AuthorizesRequests;
    public function __construct(protected OrderService $orderService) {}
    /**
     * Display a listing of the resource.
     */
    public function index(FilterOrderRequest $request)
    {
        $filters = $request->validated();
        $perPage = $filters['per_page'] ?? 10;

        try {
            $orders = $this->orderService->filterOrders($filters, $perPage);
            return api_paginate(OrderResource::collection($orders), 'Orders retrieved successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        $customer = Auth::guard('customer')->user();
        try {
            $result = $this->orderService->handleOrderCreation($request->validated(), $customer);

            if (is_array($result) && isset($result['order'])) {
                $order = $result['order'];
                $paymentInfo = $result;
                unset($paymentInfo['order']);

                return api_success([
                    'order' => new OrderResource($order),
                    'payment' => $paymentInfo
                ], 'Order created successfully', 201);
            }
            return api_success(new OrderResource($result), 'Order created successfully', 201);
        } catch (\Exception $e) {
            return api_error($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order);
        try {
            $order->load(['items.design', 'items.size', 'items.selectedOptions']);
            return api_success(new OrderResource($order), 'Order retrieved successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        try {
            $updatedOrder = $this->orderService->updateOrder($order, $request->validated());
            return api_success(new OrderResource($updatedOrder), 'Order updated successfully', 201);
        } catch (\Exception $e) {
            return api_error($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $this->authorize('delete', $order);
        try {
            $this->orderService->deleteOrder($order);
            return api_success(null, 'Order deleted successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage());
        }
    }
}
