<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\WalletTransactionStatus;
use App\Enums\WalletTransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Exception;


class Wallet extends Model
{
    protected $fillable = ['customer_id', 'balance'];

    protected $casts = [
        'balance' => 'double',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query->when($filters['type'] ?? null, fn($q, $type) => $q->where('type', $type))
            ->when($filters['date_from'] ?? null, fn($q, $df) => $q->whereDate('created_at', '>=', $df))
            ->when($filters['date_to'] ?? null, fn($q, $dt) => $q->whereDate('created_at', '<=', $dt))
            ->when($filters['status'] ?? null, fn($q, $status) => $q->where('status', $status));
    }


    public function deposit(float $amount, array $meta = [], $referenceId = null, $method = 'system'): void
    {
        $this->increment('balance', round($amount, 2));

        $this->transactions()->create([
            'type' => WalletTransactionType::DEPOSIT->value,
            'amount' => $amount,
            'method' => $method,
            'status' => WalletTransactionStatus::CONFIRMED->value,
            'reference_id' => $referenceId,
            'meta' => array_merge($meta, ['balance_after' => $this->refresh()->balance])
        ]);
    }
    public function withdraw(float $amount, WalletTransactionType $type, array $meta = [], $referenceId = null, $method = 'system'): self
    {
        if ($this->balance < $amount) {
            throw new Exception(__('messages.insufficient_balance'));
        }

        // الحسم مباشرة من قاعدة البيانات لضمان عدم حدوث تضارب
        $this->decrement('balance', round($amount, 2));

        $this->transactions()->create([
            'type' => $type->value,
            'amount' => $amount,
            'method' => $method,
            'status' => WalletTransactionStatus::CONFIRMED->value,
            'reference_id' => $referenceId,
            'meta' => array_merge($meta, ['balance_after' => $this->refresh()->balance])
        ]);

        return $this;
    }
    //   public function addBalance($amount, $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    //   {
    //     $this->balance = round($this->balance + $amount, 2);
    //     $this->save();

    //     $meta = [
    //       'balance_after' => $this->balance,
    //       'descriptions' => $description,
    //       'reference_type' => $referenceType
    //     ];

    //     $this->transactions()->create([
    //       'type' => WalletTransactionType::DEPOSIT->value,
    //       'amount' => $amount,
    //       'method' => $method,
    //       'status' => WalletTransactionStatus::CONFIRMED->value,
    //       'reference_id' => $referenceId,
    //       'meta' => $meta
    //     ]);
    //   }

    //   public function deductBalance($amount, $description = null, $type = null, $referenceType = null, $referenceId = null, $method = 'system')
    //   {
    //     $typeValue = $type ?? WalletTransactionType::WITHDRAW->value;

    //     if ($this->balance < $amount) {
    //       throw new \Exception(__('Insufficient wallet balance'));
    //     }

    //     $this->balance = round($this->balance - $amount, 2);
    //     $this->save();

    //     $meta = [
    //       'balance_after' => $this->balance,
    //       'descriptions' => $description,
    //       'reference_type' => $referenceType
    //     ];

    //     $this->transactions()->create([
    //       'type' => $typeValue,
    //       'amount' => $amount,
    //       'method' => $method,
    //       'status' => WalletTransactionStatus::CONFIRMED->value,
    //       'reference_id' => $referenceId,
    //       'meta' => $meta,
    //     ]);

    //     return $this;
    //   }

    //   public function payOrder(float $amount, int $orderId)
    //   {
    //     if ($this->balance < $amount) {
    //       throw new Exception(__('Insufficient wallet balance'));
    //     }

    //     $this->balance = round($this->balance - $amount, 2);
    //     $this->save();

    //     $this->transactions()->create([
    //       'type' => WalletTransactionType::PAYMENT->value,
    //       'amount' => $amount,
    //       'method' => PaymentMethod::WALLET->value,
    //       'status' => WalletTransactionStatus::CONFIRMED->value,
    //       'reference_id' => $orderId,
    //       'meta' => ['description' => "Payment for Order #{$orderId}"]
    //     ]);

    //     return $this;
    //   }
}
