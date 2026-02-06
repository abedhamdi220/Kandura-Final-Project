<?php

namespace App\Listeners\Customer;

use App\Events\SendInvoiceEvent;
use App\Notifications\Customer\InvoiceReadyNotification;
use App\Enums\PermissionsEnum;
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
            $customer = $order->customer;

            // التحقق: العميل موجود + يرى الفواتير + يستقبل الإشعارات
            if ($customer &&
                $customer->can(PermissionsEnum::CUST_INVOICES_VIEW_OWN) &&
                $customer->can(PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN)
            ) {
                $customer->notify(new InvoiceReadyNotification($order));
            } elseif ($customer) {
                Log::info("Invoice notification skipped for Customer #{$customer->id} due to missing permissions (View or Notify).");
            }

        } catch (\Exception $e) {
            Log::error("Error processing invoice sending for Order #{$event->order->id}: " . $e->getMessage());
        }
    }
}
