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
            $body = __('notifications.coupon.body_percentage', ['code' => $this->coupon->code, 'amount' => $this->coupon->value]);
        }

        return [
            'title' => $title,
            'body' => $body,
            'data' => ['type' => 'new_coupon', 'coupon_id' => (string)$this->coupon->id]
        ];
    }

    public function toDatabase(object $notifiable): array
    {
        // تم تعديل المفتاح هنا ليطابق ملف الترجمة الجديد
        return [
            'coupon_id' => $this->coupon->id,
            'message'   => __('notifications.coupon.database_message', ['code' => $this->coupon->code]),
            'url'       => url('/coupons'),
            'created_at' => now(),
        ];
    }
}
