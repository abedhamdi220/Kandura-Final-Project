<?php

namespace App\Notifications\Admin;

use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class CouponUsedAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Order $order,
        protected Coupon $coupon
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title'       => __('notifications.admin.coupon_used_title'),
            'message'     => __('notifications.admin.coupon_used_body', [
                'customer' => $this->order->customer->name ?? 'Unknown Customer',
                'coupon'   => $this->coupon->code,
                'amount'   => $this->order->discount_amount
            ]),
            'order_id'    => $this->order->id,
            'coupon_id'   => $this->coupon->id,
            'customer_id' => $this->order->customer_id,
            'type'        => 'coupon_usage',
            'url'         => url("/admin/orders/{$this->order->id}"),
            'created_at'  => now(),
        ];
    }
}
