<?php

namespace App\Listeners\Customer;

use App\Events\CouponCreated;
use App\Models\Customer;
use App\Notifications\Customer\NewCouponNotification;
use App\Enums\PermissionsEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class SendCouponNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(CouponCreated $event): void
    {
        $coupon = $event->coupon;

        // نستخدم chunk للتعامل مع العدد الكبير، ولكن نقوم بفلترة العملاء
        // بناءً على صلاحية استلام/عرض الإشعارات العامة
        Customer::whereHas('deviceTokens')
            ->chunk(500, function ($customers) use ($coupon) {
                try {
                    // فلترة العملاء الذين يملكون الصلاحية فقط
                    $eligibleCustomers = $customers->filter(function ($customer) {
                        return $customer->can(PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN);
                    });

                    if ($eligibleCustomers->isNotEmpty()) {
                        Notification::send($eligibleCustomers, new NewCouponNotification($coupon));
                    }
                } catch (\Exception $e) {
                    Log::error("Failed to send coupon notifications batch: " . $e->getMessage());
                }
            });
    }
}
