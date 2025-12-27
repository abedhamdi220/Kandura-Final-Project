<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\Customer;
use App\Enums\OrderStatus;

class OrderPolicy
{
    public function review(Customer $customer, Order $order, ?string $inputOrderNumber)
    {
        if ($customer->id !== $order->customer_id) {
            return false;
        }
        if ($order->order_number !== $inputOrderNumber) {
            return false;
        }
        if ($order->status !== OrderStatus::COMPLETED) {
            return false;
        }
        return true;
    }

    public function viewAny(Customer $customer): bool
    {
        return false;
    }

    public function view(Customer $customer, Order $order): bool
    {
        return $customer->id === $order->customer_id;
    }

    public function create(Customer $customer): bool
    {
        return true;
    }

    public function update(Customer $customer, Order $order): bool
    {

        return $customer->id === $order->customer_id && $order->status === OrderStatus::PENDING;
    }

    public function delete(Customer $customer, Order $order): bool
    {
     
        return $customer->id === $order->customer_id && $order->status === OrderStatus::PENDING;
    }

    public function restore(Customer $customer, Order $order): bool
    {
        return false;
    }

    public function forceDelete(Customer $customer, Order $order): bool
    {
        return false;
    }
}