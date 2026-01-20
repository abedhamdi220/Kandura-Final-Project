<?php

namespace App\Observers;

use App\Enums\PaymentStatus;
use App\Models\Order;


class OrderObserver
{
   
    public function creating(Order $order): void
    {
       $order->order_number ='KAN-'.now()->timestamp.'-'.random_int(1000,9999); 
    }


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

    
    public function deleted(Order $order): void
    {
        if ($order->invoice) {
            $order->invoice->delete();
        }
    }

  
    public function restored(Order $order): void
    {
        if ($order->invoice) {
            $order->invoice->restore();
        }
    }
}