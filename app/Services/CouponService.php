<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Validation\ValidationException;

class CouponService
{
    public function validate(?string $code, Customer $customer)
    {
        if (empty($code)) {
            return null;
        }
        $coupon = Coupon::where('code', $code)->first();
        if (!$coupon) {
            throw ValidationException::withMessages([
                'coupon_code' => __('messages.Invalid coupon code'),
            ]);
        }
        $validatedCoupon = $coupon->isValidFor($customer);
        if ($validatedCoupon !== true) {
            throw ValidationException::withMessages([
                'coupon_code' => is_string($validatedCoupon) ? __($validatedCoupon) : $validatedCoupon,
            ]);
        }
        return $coupon;
    }
    public function apply(Coupon $coupon, Order $order, Customer $customer)
    {
        $discountAmount = $coupon->calculateDiscount($order->designs_total);
        $coupon->increment('quantity');
        CouponUsage::create([
            'coupon_id' => $coupon->id,
            'customer_id' => $customer->id,
            'order_id' => $order->id
        ]);
        return $discountAmount;
    }
    public function revertUsage(Order $order)
    {
        if ($order->coupon_id) {
            $coupon = Coupon::find($order->coupon_id);
            if ($coupon) {
                $coupon->decrement('quantity');
                CouponUsage::where('order_id', $order->id)->delete();
            }
        }
    }

    public function createCoupon(array $data)
    {
        $coupon = Coupon::create($data);
        return $coupon;
    }
    public function calculateOnly(Coupon $coupon, float $amount): float
    {
        return $coupon->calculateDiscount($amount);
    }
     public function updateCoupon(Coupon $coupon, array $data): bool
    {
        return $coupon->update($data);
    }

    /**
     * حذف الكوبون
     */
    public function deleteCoupon(Coupon $coupon): ?bool
    {
        return $coupon->delete();
    }
    
    /**
     * جلب قائمة الكوبونات مع التصفح
     */
    public function listCoupons(int $perPage = 10)
    {
        return Coupon::latest()->paginate($perPage);
    }
}