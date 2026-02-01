<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Validation\ValidationException;

class CouponService
{
    public function list(array $filters = [])
    {
        return Coupon::filter($filters)
            ->latest()
            ->paginate($filters['perPage'] ?? 10);
    }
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

        // استخدام دالة الموديل للتحقق وإرجاع النتيجة
        $validationResult = $coupon->isValidFor($customer);

        if ($validationResult !== true) {
            // بما أن الموديل يرجع نص الخطأ، نستخدمه هنا
            throw ValidationException::withMessages([
                'coupon_code' => __($validationResult),
            ]);
        }

        return $coupon;
    }

    public function apply(Coupon $coupon, Order $order, Customer $customer)
    {
        // حساب الخصم
        $discountAmount = $coupon->calculateDiscount($order->designs_total);

        // تسجيل الاستخدام وتحديث العداد
        $coupon->increment('quantity');

        CouponUsage::create([
            'coupon_id' => $coupon->id,
            'customer_id' => $customer->id,
            'order_id' => $order->id,
            'discount_amount' => $discountAmount // يفضل تخزين قيمة الخصم في سجل الاستخدام للمراجعة
        ]);

        return $discountAmount;
    }

    public function revertUsage(Order $order)
    {
        if ($order->coupon_id) {
            $coupon = Coupon::find($order->coupon_id);
            if ($coupon) {
                // تقليل العداد فقط إذا كان أكبر من صفر لتجنب الأرقام السالبة
                if ($coupon->quantity > 0) {
                    $coupon->decrement('quantity');
                }
                CouponUsage::where('order_id', $order->id)->delete();
            }
        }
    }

    public function calculateOnly(Coupon $coupon, float $amount): float
    {
        return $coupon->calculateDiscount($amount);
    }

    // CRUD Methods
    public function createCoupon(array $data)
    {
        return Coupon::create($data);
    }

    public function updateCoupon(Coupon $coupon, array $data): bool
    {
        return $coupon->update($data);
    }

    public function deleteCoupon(Coupon $coupon): ?bool
    {
        return $coupon->delete();
    }
}
