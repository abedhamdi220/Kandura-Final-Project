<?php

namespace App\Listeners;

use App\Events\CouponCreated;
use App\Models\Customer;
use App\Notifications\NewCouponNotification; // تأكد من استيراد الإشعار الصحيح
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
        
        Customer::whereHas('deviceTokens')
            ->chunk(500, function ($customers) use ($coupon) {
                try {
                    Notification::send($customers, new NewCouponNotification($coupon));
                } catch (\Exception $e) {
                    Log::error("Failed to send coupon notifications batch: " . $e->getMessage());
                }
            });
    }
}