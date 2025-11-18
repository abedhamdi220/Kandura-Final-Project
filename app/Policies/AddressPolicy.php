<?php

namespace App\Policies;

use App\Models\Address;
use App\Models\User;

class AddressPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('addresses.manage') ||
            $user->can('addresses.manage-all') ||
            $user->can('addresses.manage-own');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Address $address): bool
    {
        if ($user->id === $address->user_id && $user->can('addresses.manage-own')) {
            return true;
        }
        return $user->can('addresses.manage') || $user->can('addresses.manage-all');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('addresses.manage-own') ||
            $user->can('addresses.manage') ||
            $user->can('addresses.manage-all');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Address $address): bool
    {
        if ($user->id === $address->user_id && $user->can('addresses.manage-own')) {
            return true;
        }
        return $user->can('addresses.manage') || $user->can('addresses.manage-all');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Address $address): bool
    {
        if ($user->id === $address->user_id && $user->can('addresses.manage-own')) {
            return true;
        }
        return $user->can('addresses.manage') || $user->can('addresses.manage-all');
    }
}
