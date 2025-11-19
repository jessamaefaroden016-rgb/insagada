<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run()
{
    \App\Models\User::factory()->count(10)->create();
    \App\Models\TouristSpot::factory()->count(15)->create();
    // create accommodations
    \App\Models\Accommodation::factory()->count(6)->create();
    // optionally create guides and associations
}
}
