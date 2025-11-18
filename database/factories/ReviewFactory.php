<?php

namespace Database\Factories;

use App\Models\Design;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'order_id' => Order::factory(),
            'design_id' => $this->faker->optional(0.5)->randomElement(Design::pluck('id')->toArray()),
            'rating' => $this->faker->numberBetween(1, 5),
            'comment' => $this->faker->paragraph(2),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}