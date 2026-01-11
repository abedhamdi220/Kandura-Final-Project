<?php

namespace App\Notifications;

use App\Models\Coupon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCouponCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Coupon $coupon)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        // استخدمنا :code و :value لتمرير القيم ديناميكياً في ملفات الترجمة
        return [
            'coupon_id' => $this->coupon->id,
            'message'   => __('messages.New Coupon Available: :code', ['code' => $this->coupon->code]),
            'discount'  => $this->coupon->type === 'fixed'
                ? __('messages.Get :value off!', ['value' => $this->coupon->value])
                : __('messages.Get :value% off!', ['value' => $this->coupon->value]),
            'url'        => url('/coupons'),
            'created_at' => now(),
        ];
    }
}