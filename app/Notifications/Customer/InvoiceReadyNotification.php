<?php

namespace App\Notifications\Customer;

use App\Models\Order;
use App\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class InvoiceReadyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', WhatsAppChannel::class];
    }

    public function toWhatsapp(object $notifiable): array
    {
        // تعديل: توحيد اسم المسار مع api.php
        $downloadLink = URL::signedRoute('v1.invoice.download.public', ['order' => $this->order->id]);

        $customerName = $notifiable->profile->name ?? 'User';
        $caption = __('notifications.invoice.whatsapp_message', [
            'name' => $customerName,
            'order_number' => $this->order->order_number,
            'total' => $this->order->grand_total,
            'link' => $downloadLink
        ]);

        return [
            'type' => 'document',
            'link' => $downloadLink,
            'filename' => "invoice-{$this->order->order_number}.pdf",
            'caption' => $caption,
            'fallback_text' => $caption . "\n" . $downloadLink
        ];
    }

    public function toDatabase(object $notifiable): array
    {
        // تعديل: توحيد اسم المسار مع api.php
        $downloadUrl = URL::signedRoute('invoice.download.public', ['order' => $this->order->id]);

        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'title' => __('notifications.invoice_ready_title', ['order' => $this->order->order_number]),
            'message' => __('notifications.invoice_ready_body'),
            'icon' => 'fas fa-file-invoice',
            'link' => $downloadUrl,
            'type' => 'invoice'
        ];
    }
}
