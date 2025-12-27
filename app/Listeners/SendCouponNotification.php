<?php

namespace App\Listeners;

use App\Events\CouponCreated;
use App\Http\Service\FirebaseNotificationService;
use App\Models\Customer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendCouponNotification implements ShouldQueue
{
    use InteractsWithQueue;
    /**
     * Create the event listener.
     */
    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    /**
     * Handle the event.
     */
    public function handle(CouponCreated $event): void
    {
        $coupon = $event->coupon;
        $title = 'new available coupon';
        $discountText = $coupon->type === 'fixed' ? "{$coupon->value}AED" : "{$coupon->value}%";
        $body = "use code{$coupon->code}   to get discount  {$discountText}";

        Customer::whereHas('deviceTokens')->with('deviceTokens')->chunk(500, function ($customers) use ($title, $coupon, $body) {
            foreach ($customers as $customer) {
                $tokens = $customer->deviceTokens->pluck('token')->toArray();
                
                if (!empty($tokens)) {
                    $this->firebaseService->sendToTokens(
                        $tokens,
                        $title,
                        $body,
                        ['type' => 'new_coupon', 'coupon_id' => (string)$coupon->id]
                    );
                }
                $customer->notify(new CouponCreated($coupon));
            }
        });
    }
}