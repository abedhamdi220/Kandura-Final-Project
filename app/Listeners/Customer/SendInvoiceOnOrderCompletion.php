<?php

namespace App\Listeners\Customer;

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

    if ($order->status === OrderStatus::COMPLETED->value) {
        Log::info("Order #{$order->id} is completed. Dispatching invoice event.");
        SendInvoiceEvent::dispatch($order);
    }
}
}
