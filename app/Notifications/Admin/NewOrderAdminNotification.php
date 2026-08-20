<?php

namespace App\Notifications\Admin;

use App\Channels\FcmChannel;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewOrderAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', FcmChannel::class];
    }

    public function toDatabase(object $notifiable): array
    {
        $message = __('notifications.admin.New Order #:id received.', ['id' => $this->order->id]);
        
        if ($this->order->coupon_id) {
            $message .= ' ' . __('notifications.admin.With Coupon Used.');
        }

        return [
            'type' => 'new_order',
            'order_id' => $this->order->id,
            'title' => __('notifications.admin.New Order Received'),
            'message' => $message,
            'grand_total' => $this->order->grand_total,
            'has_coupon' => !is_null($this->order->coupon_id),
            'created_at' => now(),
        ];
    }

    public function toFcm(object $notifiable): array
    {
        $body = __('notifications.admin.Order #:id - Total: :total', [
            'id' => $this->order->id, 
            'total' => $this->order->grand_total
        ]);

        return [
            'title' => __('notifications.admin.New Order Received'),
            'body'  => $body,
            'data'  => [
                'type' => 'new_order',
                'id'   => (string) $this->order->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ]
        ];
    }
}