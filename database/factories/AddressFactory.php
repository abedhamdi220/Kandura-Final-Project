<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    protected $model = Address::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(), 
            'label' => $this->faker->randomElement(['Home', 'Office', 'Other']),
            'country' => $this->faker->countryCode(),
            'city' => $this->faker->city(),
            'district' => $this->faker->streetName(),
            'street' => $this->faker->streetAddress(),
            'postal_code' => $this->faker->postcode(),
            'latitude' => $this->faker->latitude(24.0, 25.0),
            'longitude' => $this->faker->longitude(46.0, 47.0),
            'is_default' => false,
        ];
    }
}