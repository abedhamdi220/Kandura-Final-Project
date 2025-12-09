<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable=['wallet_id','type','amount','method','status','reference_id','meta'];

      protected $casts = [
        'amount' => 'decimal:2',
        'meta' => 'array', 
    ];
     public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
