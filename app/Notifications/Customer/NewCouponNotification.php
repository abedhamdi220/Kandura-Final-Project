<?php

namespace App\Notifications\Customer;

use App\Models\Coupon;
use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewCouponNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Coupon $coupon)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', FcmChannel::class];
    }

    public function toFcm(object $notifiable): array
    {
        $title = __('notifications.coupon.new_title');
        
        if ($this->coupon->type === 'fixed') {
            $body = __('notifications.coupon.body_fixed', ['code' => $this->coupon->code, 'amount' => $this->coupon->value]);
        } else {
            $body = __('notifications.coupon.body_percent', ['code' => $this->coupon->code, 'amount' => $this->coupon->value]);
        }

        return [
            'title' => $title,
            'body' => $body,
            'data' => ['type' => 'new_coupon', 'coupon_id' => (string)$this->coupon->id]
        ];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'coupon_id' => $this->coupon->id,
            'message'   => __('messages.New Coupon Available: :code', ['code' => $this->coupon->code]),
            'url'       => url('/coupons'),
            'created_at' => now(),
        ];
    }
}