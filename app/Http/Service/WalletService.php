<?php

namespace App\Http\Service;

use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function getWalletBalance()
    {
       $customer= Auth::guard('customer')->user();
        $wallet = Wallet::firstOrCreate(
            ['customer_id' => $customer->id],
            ['balance' => 0]
        );
        return $wallet;
    }
     public function getTransactions($limit = 20)
    {
        $customerId= Auth::guard('customer')->id();
        $wallet = Wallet::where('customer_id', $customerId)->first();
        if (!$wallet) {
            return collect([]);
        }
        return $wallet->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }


    public function deposit($customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            $wallet = Wallet::firstOrCreate(
                ['customer_id' => $customer->id],
                ['balance' => 0]
            );
 $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();
            return $wallet->addBalance($amount, $description, $referenceType, $referenceId, $method);
        });
    }

    public function withdraw($customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            $wallet = Wallet::firstOrCreate(
                ['customer_id' => $customer->id],
                ['balance' => 0]
            );
 $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

            return $wallet->deductBalance($amount, $description, $referenceType, $referenceId, $method);
        });
    }
public function payOrder($customer, float $amount, int $orderId)
{
    return DB::transaction(function() use ($customer, $amount, $orderId) {
        $wallet = Wallet::firstOrCreate(
            ['customer_id' => $customer->id],
            ['balance' => 0]
        );
        $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();
    
        return $wallet->payOrder($customer, $amount, $orderId);
    });
}
   
}