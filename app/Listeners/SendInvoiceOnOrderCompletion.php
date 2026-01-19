<?php

namespace App\Listeners;

use App\Enums\OrderStatus;
use App\Events\OrderStatusUpdated;
use App\Events\SendInvoiceEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendInvoiceOnOrderCompletion implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;

        $isCompleted = false;
        if ($order->status instanceof OrderStatus) {
            $isCompleted = $order->status === OrderStatus::COMPLETED;
        } else {
            $isCompleted = $order->status == 'completed' || $order->status == OrderStatus::COMPLETED->value;
        }

        if ($isCompleted) {
            Log::info("Order #{$order->id} is completed. Dispatching invoice event.");

            SendInvoiceEvent::dispatch($order);
        }
    }
}