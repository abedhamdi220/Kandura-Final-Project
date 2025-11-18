<?php

namespace Database\Factories;

use App\Models\DesignOption;
use Illuminate\Database\Eloquent\Factories\Factory;

class DesignOptionFactory extends Factory
{
    protected $model = DesignOption::class;

    public function definition()
    {
        return [
            'name' => $this->faker->words(3, true),
            'type' => $this->faker->randomElement(['collar', 'sleeve', 'pocket', 'embroidery']),
            'image_url' => $this->faker->imageUrl(300, 300, 'fashion'),
            'is_active' => true,
        ];
    }
}