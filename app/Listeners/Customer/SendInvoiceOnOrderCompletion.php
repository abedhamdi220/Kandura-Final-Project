<?php

namespace App\Listeners\Customer;

use App\Enums\OrderStatus;
use App\Enums\PermissionsEnum;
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

            $customer = $order->customer;

            // التحقق الأساسي: هل يحق للعميل رؤية الفواتير أصلاً؟
            // (التحقق من الإشعارات سيتم في الـ Listener التالي ProcessInvoiceSending)
            if ($customer && $customer->can(PermissionsEnum::CUST_INVOICES_VIEW_OWN)) {
                Log::info("Order #{$order->id} is completed. Dispatching invoice event.");
                SendInvoiceEvent::dispatch($order);
            } else {
                Log::info("Order #{$order->id} completed but customer lacks INVOICES_VIEW_OWN permission. Invoice event skipped.");
            }
        }
    }
}
