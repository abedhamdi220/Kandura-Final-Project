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
    /**
     * Create the event listener.
     */
    public function __construct(protected FirebaseNotificationService $firebaseService)
    {
    }

    /**
     * Handle the event.
     */
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;
        $customer = $order->customer;
        
        if ($customer) {
            $tokens = $customer->deviceTokens()->pluck('token')->toArray();
            
            if (!empty($tokens)) {
                $title = "your order status has been updated";
                $body = "your order status is #" . $order->order_number . "to" . $order->status;
                $data = [
                    'type' => 'order_update',
                    'order_number' => (string) $order->order_number
                ];
                try {
                    $this->firebaseService->sendToTokens($tokens, $title, $body, $data);
                    Log::info("Notification sent to Order #{$order->order_number}");
                } catch (\Exception $e) {
                    Log::error("Failed to send notification for Order #{$order->order_number}: " . $e->getMessage());
                }
            }
        }
    }
}