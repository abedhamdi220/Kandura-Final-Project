<?php

namespace App\Http\Service;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Customer;
use App\Models\Order;
use App\Notifications\NewCouponCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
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
            // نفترض أن الدالة isValidFor تعيد نص الخطأ، يفضل أن يتم التعامل مع ترجمته داخل الموديل أو هنا
            // إذا كانت تعيد نصاً إنجليزياً ثابتاً، يمكن تمريره للترجمة أيضاً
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
        try {
            $customers = Customer::all();
            if ($customers->count() > 0) {
                Notification::send($customers, new NewCouponCreated($coupon));
            }
        } catch (\Exception $e) {
            Log::error('Coupon notification failed: ' . $e->getMessage());
        }

        return $coupon;
    }
    public function calculateOnly(Coupon $coupon, float $amount): float
    {
        return $coupon->calculateDiscount($amount);
    }
}