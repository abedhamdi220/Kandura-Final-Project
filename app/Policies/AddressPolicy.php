<?php

namespace App\Policies;

use App\Models\Address;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AddressPolicy
{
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
    public function view(Customer $customer, Address $address): bool
    {
        return $customer->id===$address->customer_id;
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
    public function update(Customer $customer, Address $address): bool
    {
        return $customer->id===$address->customer_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Customer $customer, Address $address): bool
    {
        return $customer->id===$address->customer_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Customer $customer, Address $address): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Customer $customer, Address $address): bool
    {
        return false;
    }
}
