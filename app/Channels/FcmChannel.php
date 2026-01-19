<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use App\Http\Service\FirebaseNotificationService;
use Illuminate\Support\Facades\Log;

class FcmChannel
{
    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    public function send($notifiable, Notification $notification): void
    {
        if (!method_exists($notification, 'toFcm')) {
            return;
        }

        $payload = $notification->toFcm($notifiable);

        $tokens = $notifiable->deviceTokens()->pluck('token')->toArray();

        if (empty($tokens)) {
            return;
        }
        try {
            $this->firebaseService->sendToTokens(
                $tokens,
                $payload['title'],
                $payload['body'],
                $payload['data'] ?? []
            );
        } catch (\Exception $e) {
            Log::error("FCM Channel Error: " . $e->getMessage());
        }
    }
}