<?php

namespace App\Http\Service;

use App\Models\Address;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AddressService
{

   public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
{
    $q = Address::with('customer', 'city')->filter($filters);

    // التحقق من وجود معرف العميل لتقييد النتائج
    if (!empty($filters['customer_id'])) {
        $q->where('customer_id', $filters['customer_id']);
    }

    $q->when(!empty($filters['sort_by']), fn(Builder $q) => $q->sort($filters['sort_by'], $filters['sort_dir'] ?? 'asc'));

    return $q->paginate($perPage);
}
    public function createAddress(array $data): Address
    {
        return DB::transaction(function () use ($data) {
            $customerId = $data['customer_id'] ?? auth('customer')->id();
            $data['customer_id'] = $customerId;
            $hasAddresses = Address::where('customer_id', $customerId)->exists();
            if (! $hasAddresses) {
                $data['is_default'] = true;
            }
            if (!empty($data['is_default']) && $data['is_default']) {
                Address::where('customer_id', $customerId)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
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
