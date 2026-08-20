<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\Review;


class ReviewPolicy
{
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
    public function view(Customer $customer, Review $review): bool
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
    public function update(Customer $customer, Review $review): bool
    {
          return $customer->id === $review->customer_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Customer $customer, Review $review): bool
    {
        return $customer->id === $review->customer_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Customer $customer, Review $review): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Customer $customer, Review $review): bool
    {
        return false;
    }
}
