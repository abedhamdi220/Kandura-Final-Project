<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;


class Coupon extends Model
{
    protected $table = 'coupons';

    protected $fillable = [
        'code',
        'type', // 'fixed' or 'percentage'
        'value',
        'limit', // Global usage limit
        'quantity', // Current global usage count
        'max_usage_per_user', // Per user limit
        'expires_at',
        'is_enabled',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_enabled' => 'boolean',
        'value'      => 'float',
        'quantity'   => 'integer',
        'limit'      => 'integer',
    ];
    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }
    public function calculateDiscount(float $totalAmount)
    {

        if ($this->type === 'percentage') {
            return ($totalAmount * $this->value) / 100;
        }
        return min($this->value, $totalAmount);
    }
    public function isValidFor($customer) {

        if(!$this->is_enabled) {
            return "Coupon is disabled";
        }   
        if($this->expires_at && $this->expires_at < now()) {
            return "Coupon is expired";
        }
        if($this->limit <= $this->quantity) {
            return "Coupon limit reached";
        }
        if($this->max_usage_per_user > 0 && $this->usages()->where('customer_id', $customer->id)->count() >= $this->max_usage_per_user) {
            return "Coupon usage limit reached";
        }
        return true;
    }
}
