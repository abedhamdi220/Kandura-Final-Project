<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Customer;
use App\Enums\PaymentMethod;
use Illuminate\Support\Facades\DB;
use App\Enums\WalletTransactionType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class WalletService
{
    public function getWalletBalance(Customer $customer): Wallet
    {
        return $customer->wallet()->firstOrCreate([
            'customer_id' => $customer->id
        ], [
            'balance' => 0
        ]);
    }

    public function getTransactions(Customer $customer, array $filters = []): LengthAwarePaginator
    {
        $wallet = $this->getWalletBalance($customer);

        // استخدام السكوب الجديد يجعل الكود هنا سطراً واحداً وواضحاً جداً
        return $wallet->transactions()
            ->filter($filters)
            ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_dir'] ?? 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function deposit(Customer $customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            $wallet = $this->getWalletBalance($customer);
            // القفل للقراءة لضمان أن العملية لا تتداخل مع عمليات سحب أخرى
            $wallet->lockForUpdate()->get();

            $meta = ['description' => $description, 'reference_type' => $referenceType];
            return $wallet->deposit($amount, $meta, $referenceId, $method);
        });
    }

    public function withdraw(Customer $customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            $wallet = $this->getWalletBalance($customer);
            $wallet->lockForUpdate()->get();

            $meta = ['description' => $description, 'reference_type' => $referenceType];
            return $wallet->withdraw($amount, WalletTransactionType::WITHDRAW, $meta, $referenceId, $method);
        });
    }
    public function payOrder(Customer $customer, float $amount, int $orderId)
    {
        return DB::transaction(function () use ($customer, $amount, $orderId) {
            $wallet = $this->getWalletBalance($customer);
            $wallet->lockForUpdate()->get();

            return $wallet->withdraw(
                $amount,
                WalletTransactionType::PAYMENT,
                ['description' => "Payment for Order #{$orderId}"],
                $orderId,
                PaymentMethod::WALLET->value
            );
        });
    }
}
