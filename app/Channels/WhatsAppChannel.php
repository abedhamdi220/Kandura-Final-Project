<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use App\Http\Service\UltraMsgService;
use Illuminate\Support\Facades\Log;

class WhatsAppChannel
{
    public function __construct(protected UltraMsgService $ultraMsgService)
    {
    }

    public function send($notifiable, Notification $notification): void
    {
        if (!method_exists($notification, 'toWhatsapp')) {
            return;
        }

        $phone = $notifiable->phone ?? null;

        if (!$phone) {
            return;
        }

        $message = $notification->toWhatsapp($notifiable);

        try {
            if (isset($message['type']) && $message['type'] === 'document') {
                $sent = $this->ultraMsgService->sendDocument(
                    $phone,
                    $message['link'],
                    $message['filename'],
                    $message['caption']
                );

                if (!$sent && isset($message['fallback_text'])) {
                    $this->ultraMsgService->sendWhatsAppMessage($phone, $message['fallback_text']);
                }
            } else {
                $this->ultraMsgService->sendWhatsAppMessage($phone, $message['body']);
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp Channel Error: " . $e->getMessage());
        }
    }
}