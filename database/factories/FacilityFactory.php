<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company().' Hospital',
            'type' => 'hospital',
            'city' => 'Islamabad',
            'lat' => 33.70 + fake()->randomFloat(4, -0.05, 0.05),
            'lng' => 73.05 + fake()->randomFloat(4, -0.05, 0.05),
            'address' => fake()->streetAddress(),
            'phone' => null,
            'emergency' => false,
            'specialities' => '',
            'source' => 'manual',
        ];
    }
}
