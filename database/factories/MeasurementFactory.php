<?php

namespace Database\Factories;

use App\Models\Measurement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MeasurementFactory extends Factory
{
    protected $model = Measurement::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'name' => 'Default Measurements',
            'chest' => $this->faker->randomFloat(2, 90, 120),
            'waist' => $this->faker->randomFloat(2, 80, 110),
            'sleeve' => $this->faker->randomFloat(2, 60, 70),
            'shoulder' => $this->faker->randomFloat(2, 45, 55),
            'hip' => $this->faker->randomFloat(2, 90, 120),
            'height' => $this->faker->randomFloat(2, 160, 190),
            'notes' => $this->faker->sentence(),
        ];
    }
}