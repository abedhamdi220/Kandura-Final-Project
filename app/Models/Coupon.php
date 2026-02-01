<?php

namespace App\Models;

use App\Enums\CouponType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Coupon extends Model
{
    protected $table = 'coupons';

    protected $fillable = [
        'code',
        'type',
        'value',
        'limit',
        'quantity',
        'max_usage_per_user',
        'min_purchase',
        'expires_at',
        'is_enabled',
    ];

    protected $casts = [
         'type' => CouponType::class,
        'expires_at' => 'datetime',
        'is_enabled' => 'boolean',
        'value'      => 'float',
        'quantity'   => 'integer',
        'limit'      => 'integer',
        'min_purchase' => 'float',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }
    public function scopeFilter(Builder $query, array $filters)
    {
        $query->when($filters['q'] ?? null, function ($q, $search) {
            $q->where(function ($subQ) use ($search) {
                $subQ->where('code', 'like', "%{$search}%")
                     ->orWhere('value', 'like', "%{$search}%");
            });
        });

        $query->when($filters['type'] ?? null, function ($q, $type) {
            $q->where('type', $type);
        });
        $query->when(isset($filters['status']) && $filters['status'] !== '', function ($q) use ($filters) {
            $q->where('is_enabled', (bool)$filters['status']);
        });

        return $query;
    }

    public function calculateDiscount(float $totalAmount): float
    {
        if ($this->type === 'percentage') {
            $discount = ($totalAmount * $this->value) / 100;
            return $discount;
        }
        return min($this->value, $totalAmount);
    }
    public function isValidFor($customer)
    {
        if (!$this->is_enabled) {
            return "messages.coupon_disabled";
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return "messages.coupon_expired";
        }

        if ($this->limit > 0 && $this->quantity >= $this->limit) {
            return "messages.coupon_limit_reached";
        }

        if ($this->max_usage_per_user > 0) {
            $userUsageCount = $this->usages()->where('customer_id', $customer->id)->count();
            if ($userUsageCount >= $this->max_usage_per_user) {
                return "messages.coupon_user_limit_reached";
            }
        }

        return true;
    }
}
