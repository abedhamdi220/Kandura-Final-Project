<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\WalletTransactionStatus;
use App\Enums\WalletTransactionType;
use Exception;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
  protected $fillable = ['customer_id', 'balance'];

  // Casting balance to double ensures PHP treats it as a float/number, not string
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

  public function addBalance($amount, $description = null, $referenceType = null, $referenceId = null, $method = 'system')
  {
    // Rounding helps avoid floating point precision errors
    $this->balance = round($this->balance + $amount, 2);
    $this->save();

    $meta = [
      'balance_after' => $this->balance,
      'descriptions' => $description,
      'reference_type' => $referenceType
    ];

    $this->transactions()->create([
      'type' => WalletTransactionType::DEPOSIT->value, // Use Enum value explicitly
      'amount' => $amount,
      'method' => $method,
      'status' => WalletTransactionStatus::CONFIRMED->value,
      'reference_id' => $referenceId,
      'meta' => $meta
    ]);
  }

  public function deductBalance($amount, $description = null, $type = null, $referenceType = null, $referenceId = null, $method = 'system')
  {
    // Use default value if null, ensuring we get the Enum Value
    $typeValue = $type ?? WalletTransactionType::WITHDRAW->value;

    if ($this->balance < $amount) {
      throw new \Exception(__('Insufficient wallet balance'));
    }

    $this->balance = round($this->balance - $amount, 2);
    $this->save();

    $meta = [
      'balance_after' => $this->balance,
      'descriptions' => $description,
      'reference_type' => $referenceType
    ];

    $this->transactions()->create([
      'type' => $typeValue,
      'amount' => $amount,
      'method' => $method,
      'status' => WalletTransactionStatus::CONFIRMED->value,
      'reference_id' => $referenceId,
      'meta' => $meta,
    ]);

    return $this;
  }

  public function payOrder(float $amount, int $orderId)
  {
    if ($this->balance < $amount) {
      throw new Exception(__('Insufficient wallet balance'));
    }

    $this->balance = round($this->balance - $amount, 2);
    $this->save();

    $this->transactions()->create([
      'type' => WalletTransactionType::PAYMENT->value,
      'amount' => $amount,
      'method' => PaymentMethod::WALLET->value,
      'status' => WalletTransactionStatus::CONFIRMED->value,
      'reference_id' => $orderId,
      'meta' => ['description' => "Payment for Order #{$orderId}"]
    ]);

    return $this;
  }
}