<?php

namespace App\Observers;

use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Order;


class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function creating(Order $order): void
    {
       $order->order_number ='KAN-'.now()->timestamp.'-'.random_int(1000,9999); 
    }

    // تم إزالة دالة created من هنا لأن المنطق انتقل إلى المستمع CreateInvoice

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if (!$order->invoice) {
            return;
        }

        if ($order->isDirty('grand_total') || $order->isDirty('payment_status')) {
            
            $invoiceData = [
                'total_amount' => $order->grand_total
            ];

            if ($order->payment_status === PaymentStatus::PAID) {
                $invoiceData['status'] = 'paid';
            } elseif ($order->payment_status === PaymentStatus::UNPAID) {
                $invoiceData['status'] = 'unpaid';
            }

            $order->invoice->update($invoiceData);
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        if ($order->invoice) {
            $order->invoice->delete();
        }
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        if ($order->invoice) {
            $order->invoice->restore();
        }
    }
}