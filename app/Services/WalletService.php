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
    public function list(array $filters = [])
    {
        return Customer::with('wallet')
            ->filter($filters)
            ->latest()
            ->paginate($filters['perPage'] ?? 10);
    }

    public function getWalletBalance(Customer $customer): Wallet
    {
        // استخدام updateOrCreate لضمان وجود المحفظة قبل البدء
        return Wallet::firstOrCreate([
            'customer_id' => $customer->id
        ], [
            'balance' => 0
        ]);
    }

    public function getTransactions(Customer|int $customer, array $filters = []): LengthAwarePaginator
    {
        if (is_int($customer)) {
            $customer = Customer::findOrFail($customer);
        }

        $wallet = $this->getWalletBalance($customer);

        return $wallet->transactions()
            ->filter($filters)
            ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_dir'] ?? 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * عملية الإيداع - تم إصلاح منطق القفل والحفظ
     */
    public function deposit(Customer $customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            // الإصلاح: جلب المحفظة مع القفل مباشرة من قاعدة البيانات
            $wallet = Wallet::where('customer_id', $customer->id)->lockForUpdate()->first();

            if (!$wallet) {
                $wallet = $this->getWalletBalance($customer);
            }

            $meta = [
                'description' => $description,
                'reference_type' => $referenceType
            ];

            // استدعاء ميثود الإيداع داخل الموديل
            $wallet->deposit($amount, $meta, $referenceId, $method);

            return $wallet;
        });
    }

    /**
     * عملية السحب - تم إصلاح منطق القفل والحفظ
     */
    public function withdraw(Customer $customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            $wallet = Wallet::where('customer_id', $customer->id)->lockForUpdate()->first();

            if (!$wallet) {
                $wallet = $this->getWalletBalance($customer);
            }

            $meta = [
                'description' => $description,
                'reference_type' => $referenceType
            ];

            // ميثود السحب داخل الموديل تقوم بالخصم والحفظ
            $wallet->withdraw($amount, WalletTransactionType::WITHDRAW, $meta, $referenceId, $method);

            return $wallet;
        });
    }

    public function payOrder(Customer $customer, float $amount, int $orderId)
    {
        return DB::transaction(function () use ($customer, $amount, $orderId) {
            $wallet = Wallet::where('customer_id', $customer->id)->lockForUpdate()->first();

            $wallet->withdraw(
                $amount,
                WalletTransactionType::PAYMENT,
                ['description' => "Payment for Order #{$orderId}"],
                $orderId,
                PaymentMethod::WALLET->value
            );

            return true;
        });
    }
}
