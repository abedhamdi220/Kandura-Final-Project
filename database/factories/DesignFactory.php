<?php

namespace Database\Factories;

use App\Models\Design;
use App\Models\Measurement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DesignFactory extends Factory
{
    protected $model = Design::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'measurement_id' => Measurement::factory(),
            'title' => $this->faker->words(3, true) . ' Design',
            'fabric' => $this->faker->randomElement(['Cotton', 'Polyester', 'Silk', 'Wool']),
            'color' => $this->faker->safeColorName(),
            'quantity' => 1,
            'unit_price' => $this->faker->randomFloat(2, 150, 400),
            'embroidery_details' => $this->faker->sentence(),
            'images' => [
                $this->faker->imageUrl(640, 480, 'kandura'),
                $this->faker->imageUrl(640, 480, 'fabric')
            ],
            'is_active' => true,
        ];
    }
}