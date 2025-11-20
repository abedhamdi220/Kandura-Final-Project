<?php

namespace App\Http\Service\Customer;

use App\Models\Address;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddressService
{
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        // Changed 'user' to 'customer'
        $q = Address::with('customer')->filter($filters);

        $q->when(!empty($filters['sort_by']), fn(Builder $q) => $q->sort($filters['sort_by'], $filters['sort_dir'] ?? 'asc'));

        // Check for customer_id (matching database column)
        if (!empty($filters['customer_id'])) {
            $q->where('customer_id', $filters['customer_id']);
        }

        // If no specific ID is passed, default to current logged in customer
        if (empty($filters['customer_id']) && Auth::check()) {
            $q->where('customer_id', Auth::id());
        }

        return $q->paginate($perPage);
    }

    public function createAddress(array $data): Address
    {
        return DB::transaction(function () use ($data) {
            $user = Auth::user();

            // FIX: Database column is customer_id, not user_id
            $data['customer_id'] = $user->id;

            // Logic: If this is the first address, make it default automatically
            if (! $user->addresses()->exists()) {
                $data['is_default'] = true;
            }

            // Logic: If setting this as default, unset others
            if (!empty($data['is_default']) && $data['is_default']) {
                $user->addresses()->where('is_default', true)->update(['is_default' => false]);
            }

            return Address::create($data);
        });
    }

    public function updateAddress(array $data, Address $address): Address
    {
        DB::transaction(function () use ($data, $address) {
            if (!empty($data['is_default']) && $data['is_default']) {
                // FIX: Use the relationship on the address instance
                $address->customer->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }
            $address->update($data);
        });

        return $address->fresh();
    }

    public function deleteAddress(Address $address)
    {
        return $address->delete();
    }
}
