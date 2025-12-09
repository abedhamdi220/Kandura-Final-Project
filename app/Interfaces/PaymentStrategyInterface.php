<?php

namespace App\Interfaces;

use App\Models\Customer;
use App\Models\Order;

interface PaymentStrategyInterface
{

   public function pay(Order $order,Customer $customer):array;
}
