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

        $q = Address::with('customer')->filter($filters);
        $q->when(!empty($filters['sort_by']), fn(Builder $q) => $q->sort($filters['sort_by'], $filters['sort_dir'] ?? 'asc'));
        if (!empty($filters['customer_id'])) {
            $q->where('customer_id', $filters['customer_id']);
        }
        if (empty($filters['customer_id']) && Auth::check()) {
            $q->where('customer_id', Auth::id());
        }

        return $q->paginate($perPage);
    }

    public function createAddress(array $data): Address
    {
        return DB::transaction(function () use ($data) {
            $user = Auth::user();
            $data['customer_id'] = $user->id;
            if (! $user->addresses()->exists()) {
                $data['is_default'] = true;
            }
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
