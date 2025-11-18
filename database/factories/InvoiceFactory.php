<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition()
    {
        $total = $this->faker->randomFloat(2, 200, 2000);
        $tax = $total * 0.15; // 15% tax
        $shipping = $this->faker->randomFloat(2, 25, 50);
        
        return [
            'order_id' => Order::factory(),
            'invoice_number' => 'INV-' . $this->faker->unique()->numberBetween(100000, 999999),
            'total' => $total + $tax + $shipping,
            'tax' => $tax,
            'shipping' => $shipping,
            'pdf_url' => $this->faker->optional()->url(),
        ];
    }
}