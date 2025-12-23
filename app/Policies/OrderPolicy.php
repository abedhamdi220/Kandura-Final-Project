<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\Customer;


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
        if ($order->status !== 'completed') {
            return false;
        }
        return true;
    }
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Customer $customer): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Customer $customer, Order $order): bool
    {
        return $customer->id === $order->customer_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Customer $customer): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Customer $customer, Order $order): bool
    {
        return $customer->id === $order->customer_id && $order->status === 'pending';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Customer $customer, Order $order): bool
    {
        return $customer->id === $order->customer_id && $order->status === 'pending';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Customer $customer, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Customer $customer, Order $order): bool
    {
        return false;
    }
}
