<?php

namespace App\Listeners\Customer;

use App\Events\SendInvoiceEvent;
use App\Notifications\Customer\InvoiceReadyNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ProcessInvoiceSending implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(SendInvoiceEvent $event): void
    {
        try {
            $order = $event->order;
            if ($order->customer) {
                $order->customer->notify(new InvoiceReadyNotification($order));
            }

        } catch (\Exception $e) {
            Log::error("Error processing invoice sending for Order #{$event->order->id}: " . $e->getMessage());
        }
    }
}