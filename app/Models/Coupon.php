<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;
    protected $fillable = [
        'code', 'discount_percentage', 'max_amount',
        'expires_at', 'is_active', 'usage_limit', 'used_count'
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'expires_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isValid()
    {
        return $this->is_active && (!$this->expires_at || $this->expires_at > now());
    }
}
