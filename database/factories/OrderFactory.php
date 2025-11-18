<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'address_id' => Address::factory(),
            'coupon_id' => $this->faker->optional(0.3)->randomElement(Coupon::pluck('id')->toArray()),
            'total' => $this->faker->randomFloat(2, 100, 2000),
            'payment_method' => $this->faker->randomElement(['cash', 'wallet', 'card']),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'processing', 'completed', 'cancelled']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}