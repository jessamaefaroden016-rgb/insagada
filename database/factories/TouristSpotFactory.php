<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TouristSpotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'description' => $this->faker->paragraph(),
            'location' => $this->faker->city(),
            'image' => null
        ];
    }
}
