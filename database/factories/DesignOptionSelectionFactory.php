<?php

namespace Database\Factories;

use App\Models\Design;
use App\Models\DesignOption;
use App\Models\DesignOptionSelection;
use Illuminate\Database\Eloquent\Factories\Factory;

class DesignOptionSelectionFactory extends Factory
{
    protected $model = DesignOptionSelection::class;

    public function definition()
    {
        return [
            'design_id' => Design::factory(),
            'design_option_id' => DesignOption::factory(),
            'value' => $this->faker->word(),   
        ];
    }
}