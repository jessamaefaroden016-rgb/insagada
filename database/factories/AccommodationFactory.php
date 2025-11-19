<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AccommodationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' Lodge',
            'type' => $this->faker->randomElement(['hotel', 'lodge', 'homestay']),
            'available_rooms' => $this->faker->numberBetween(5, 50),
            'price_per_night' => $this->faker->randomFloat(2, 500, 2500),
            'description' => $this->faker->sentence(),
        ];
    }
}