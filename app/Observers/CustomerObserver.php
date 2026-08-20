<?php

namespace App\Observers;

use App\Models\Customer;


class CustomerObserver
{
    public function created(Customer $customer): void
    {
        $customer->wallet()->create([
            'balance' => 0,
        ]);
    }
}
