<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;


class Wallet extends Model
{
  protected $fillable=['customer_id','balance'];
  
  public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
     
  public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
    public function addBalance($amount,$description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        $this->balance+=$amount;
        $this->save();
        $meta=[
          'balance_after'=>$this->balance,
          'descriptions'=>$description,
          'reference_type' => $referenceType
        ];
        $this->transactions()->create([
          'type'=>'deposit',
          'amount'=>$amount,
          'method'=>$method,
          'status'=>'confirmed',
          'reference_id' => $referenceId,
          'meta' => $meta
        ]);
       
    }
    public function deductBalance($amount,$description = null,$type='withdraw',$referenceType = null, $referenceId = null, $method = 'system')
    {
     if ($this->balance < $amount) {
            throw new \Exception('Insufficient wallet balance');
        }
$this->balance-=$amount;
$this->save();
$meta=[
  'balance_after'=>$this->balance,
  'descriptions'=>$description,
  'reference_type' => $referenceType
];
$this->transactions()->create([
  'type'=>$type,
  'amount'=>$amount,
   'method'=>$method,
   'status' => 'confirmed',
            'reference_id' => $referenceId,
            'meta' => $meta,
     ]);
    return $this;
    }
     public function payOrder($customer, float $amount, int $orderId)
    {
        if ($this->balance < $amount) {
            throw new Exception('رصيد المحفظة غير كافٍ لإتمام الطلب');
        }

        $this->transactions()->create([
            'type' => 'payment',
            'amount' => $amount,
            'method' => 'wallet',
            'status' => 'confirmed',
            'reference_id' => $orderId,
            'meta' => ['description' => "Payment for Order #{$orderId}"]
        ]);
        $this->balance -= $amount;
        $this->save();

        return $this;
    }
    
}
