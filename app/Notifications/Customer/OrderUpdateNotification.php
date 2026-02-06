<?php

namespace App\Notifications\Customer;

use App\Models\Order;
use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels; // ضروري عند التعامل مع Models في الـ Queue

class OrderUpdateNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels; // تم إضافة SerializesModels

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', FcmChannel::class];
    }


    public function toDatabase(object $notifiable): array
    {
        return [
            'order_id'     => $this->order->id,
            'order_number' => $this->order->order_number,
            // يجب تحويل الـ Enum إلى قيمته النصية
            'status'       => $this->order->status->value,
            'title'        => __('notifications.order.update_title'),
            'message'      => __('notifications.order.update_body', [
                'order_number' => $this->order->order_number,
                // عند العرض في رسالة، نستخدم label() للحصول على الاسم المترجم بدلاً من الكائن
                'status' => $this->order->status->label()
            ]),
            'url'          => url('/orders/' . $this->order->id),
            'icon'         => 'fas fa-box-open',
            'created_at'   => now(),
        ];
    }

    public function toFcm(object $notifiable): array
    {
        return [
            'title' => __('notifications.order.update_title'),
            'body'  => __('notifications.order.update_body', [
                'order_number' => $this->order->order_number,
                // استخدام label() للترجمة
                'status' => $this->order->status->label()
            ]),
            'data'  => [
                'type' => 'order_update',
                'order_number' => (string) $this->order->order_number,
                // استخدام value للقيمة الخام
                'status' => (string) $this->order->status->value
            ]
        ];
    }
}
