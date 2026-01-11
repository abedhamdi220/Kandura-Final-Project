<?php

namespace App\Listeners;

use App\Events\CouponCreated;
use App\Http\Service\FirebaseNotificationService;
use App\Models\Customer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendCouponNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    public function handle(CouponCreated $event): void
    {
        $coupon = $event->coupon;
        
        // Localization logic
        $title = __('notifications.coupon.new_title');
        
        if ($coupon->type === 'fixed') {
            $body = __('notifications.coupon.body_fixed', ['code' => $coupon->code, 'amount' => $coupon->value]);
        } else {
            $body = __('notifications.coupon.body_percent', ['code' => $coupon->code, 'amount' => $coupon->value]);
        }

        // Processing in chunks with better error handling
        Customer::whereHas('deviceTokens')
            ->with('deviceTokens')
            ->chunk(500, function ($customers) use ($title, $coupon, $body) {
                foreach ($customers as $customer) {
                    try {
                        $tokens = $customer->deviceTokens->pluck('token')->toArray();
                        
                        if (!empty($tokens)) {
                            $this->firebaseService->sendToTokens(
                                $tokens,
                                $title,
                                $body,
                                ['type' => 'new_coupon', 'coupon_id' => (string)$coupon->id]
                            );
                        }
                        // Ensure your Customer model implements MustVerifyEmail or use generic Notification
                        $customer->notify(new CouponCreated($coupon)); 
                        // Note: If you use database notifications, uncomment above.
                        
                    } catch (\Exception $e) {
                        Log::error("Failed to notify customer {$customer->id} for coupon: " . $e->getMessage());
                    }
                }
            });
    }
}