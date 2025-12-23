<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Design;
use App\Models\Customer;
use Illuminate\Auth\Access\Response;

class DesignPolicy
{
     public function review(Customer $customer, Design $design, ?string $orderNumber = null)
    {
        return $design->is_active === true 
            && $design->customer_id !== $customer->id;
    }
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Customer $customer): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Customer $customer, Design $design): bool
    {
        return true;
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
    public function update(Customer $customer, Design $design): bool
    {
        return $customer->id===$design->customer_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Customer $customer, Design $design): bool
    {
        return $customer->id===$design->customer_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Customer $customer, Design $design): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Customer $customer, Design $design): bool
    {
        return false;
    }
}
