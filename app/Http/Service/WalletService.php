<?php

namespace App\Http\Service;

use App\Models\Customer;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;


class WalletService
{
    
    public function getWalletBalance(Customer $customer)
    {
        return $customer->wallet ?? $this->createWalletFallback($customer);
    }

    public function getTransactions(string $customerId, $limit = 20)
    {
       
        return Wallet::where('customer_id', $customerId)
            ->firstOrFail() 
            ->transactions()
            ->latest()
            ->paginate($limit);
    }

    public function deposit($customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {

            $wallet = Wallet::where('customer_id', $customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            return $wallet->addBalance($amount, $description, $referenceType, $referenceId, $method);
        });
    }

    public function withdraw($customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            
            $wallet = Wallet::where('customer_id', $customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            return $wallet->deductBalance($amount, $description, $referenceType, $referenceId, $method);
        });
    }

    public function payOrder($customer, float $amount, int $orderId)
    {
        return DB::transaction(function() use ($customer, $amount, $orderId) {
            
            $wallet = Wallet::where('customer_id', $customer->id)
                ->lockForUpdate()
                ->firstOrFail();
        
            return $wallet->payOrder($customer, $amount, $orderId);
        });
    }
    private function createWalletFallback(Customer $customer)
    {
        return $customer->wallet()->create(['balance' => 0]);
    }
}