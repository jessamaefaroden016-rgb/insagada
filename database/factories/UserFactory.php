<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class UserFactory extends Factory
{
  
    protected static ?string $password;

    
      @return array<string, mixed>
     
    public function definition()
{
    return [
        'name' => $this->faker->company(),
        'description' => $this->faker->paragraph(),
        'location' => $this->faker->city(),
        'image' => null
    ];
}

    
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
