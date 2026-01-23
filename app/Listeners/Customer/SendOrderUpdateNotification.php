<?php

namespace App\Listeners\Customer;

use App\Events\OrderStatusUpdated;
use App\Notifications\Customer\OrderUpdateNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOrderUpdateNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;
        
        if ($order->customer) {
            $order->customer->notify(new OrderUpdateNotification($order));
            Log::info("Notification queued for Order #{$order->order_number}");
        }
    }
}