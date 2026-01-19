<?php

namespace App\Notifications;

use App\Models\Order;
use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class OrderUpdateNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        // تم إضافة 'database'
        return ['database', FcmChannel::class];
    }

    // الدالة الجديدة
    public function toDatabase(object $notifiable): array
    {
        return [
            'order_id'     => $this->order->id,
            'order_number' => $this->order->order_number,
            'status'       => $this->order->status,
            'title'        => __('notifications.order.update_title'),
            'message'      => __('notifications.order.update_body', [
                'order_number' => $this->order->order_number,
                'status' => $this->order->status
            ]),
            'url'          => url('/orders/' . $this->order->id),
            'icon'         => 'fas fa-box-open',
            'created_at'   => now(),
        ];
    }

    public function toFcm(object $notifiable): array
    {
         // ... (يبقى الكود القديم كما هو) ...
        return [
            'title' => __('notifications.order.update_title'),
            'body'  => __('notifications.order.update_body', [
                'order_number' => $this->order->order_number,
                'status' => $this->order->status
            ]),
            'data'  => [
                'type' => 'order_update',
                'order_number' => (string) $this->order->order_number
            ]
        ];
    }
}