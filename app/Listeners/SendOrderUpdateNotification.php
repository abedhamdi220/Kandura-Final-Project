<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Http\Service\FirebaseNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOrderUpdateNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    public function handle(OrderStatusUpdated $event): void
    {
        try {
            $order = $event->order;
            $customer = $order->customer;
            
            if ($customer) {
                $tokens = $customer->deviceTokens()->pluck('token')->toArray();
                
                if (!empty($tokens)) {
                    // Use Localization
                    $title = __('notifications.order.update_title');
                    $body = __('notifications.order.update_body', [
                        'order_number' => $order->order_number,
                        'status' => $order->status
                    ]);
                    
                    $data = [
                        'type' => 'order_update',
                        'order_number' => (string) $order->order_number
                    ];
                    
                    $this->firebaseService->sendToTokens($tokens, $title, $body, $data);
                    Log::info("Notification sent to Order #{$order->order_number}");
                }
            }
        } catch (\Exception $e) {
            Log::error("Failed to send notification for Order #{$event->order->order_number}: " . $e->getMessage());
        }
    }
}