<?php

namespace App\Listeners\Customer;

use App\Events\OrderCreated;
use App\Models\Invoice;
use App\Enums\PaymentStatus;
use App\Enums\PermissionsEnum;
use Illuminate\Support\Facades\Log;

class CreateInvoice
{
    public function handle(OrderCreated $event): void
    {
        $order = $event->order;
        $customer = $order->customer;

        // التحقق من أن العميل موجود ويمتلك صلاحية عرض الفواتير قبل إنشائها
        // ملاحظة: إذا كان العميل "Restricted" ولا يملك صلاحية الفواتير، لن يتم إنشاء سجل فاتورة له
        if ($customer && $customer->can(PermissionsEnum::CUST_INVOICES_VIEW_OWN)) {
            Invoice::create([
                'order_id'     => $order->id,
                'customer_id'  => $order->customer_id,
                'total_amount' => $order->grand_total,
                'status'       => $order->payment_status === PaymentStatus::PAID ? 'paid' : 'unpaid',
                'issued_at'    => now(),
            ]);
        } else {
            Log::info("Invoice creation skipped for Order #{$order->id} due to customer permissions.");
        }
    }
}
