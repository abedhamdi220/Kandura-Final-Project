<?php

namespace App\Observers;

use App\Models\Invoice;

class InvoiceObserver
{
   
    public function creating(Invoice $invoice): void
    {
        $invoice->invoice_number='INV-'.now()->timestamp.'-'.random_int(1000,9999); 
    }

    
    public function updated(Invoice $invoice): void
    {
        //
    }

  
    public function deleted(Invoice $invoice): void
    {
        //
    }

   
    public function restored(Invoice $invoice): void
    {
        //
    }

    public function forceDeleted(Invoice $invoice): void
    {
        //
    }
}
