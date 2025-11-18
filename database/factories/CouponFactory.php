<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition()
    {
        return [
            'code' => Str::upper(Str::random(8)),
            'discount_percentage' => $this->faker->randomElement([10, 15, 20, 25]),
            'max_amount' => $this->faker->optional(0.5, 100)->randomFloat(2, 50, 200), 
            'expires_at' => $this->faker->dateTimeBetween('now', '+1 month'),
            'is_active' => true,
            'usage_limit' => $this->faker->optional(0.7)->numberBetween(100, 500), 
        ];
    }
}