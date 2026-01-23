<?php

namespace App\Listeners\Customer;

use App\Events\OrderCreated;
use App\Models\Invoice;
use App\Enums\PaymentStatus;

class CreateInvoice
{
   
    public function handle(OrderCreated $event): void
    {
        $order = $event->order;

        Invoice::create([
            'order_id'     => $order->id,
            'customer_id'  => $order->customer_id,
            'total_amount' => $order->grand_total,
            'status'       => $order->payment_status === PaymentStatus::PAID ? 'paid' : 'unpaid',
            'issued_at'    => now(),
        ]);
    }
}