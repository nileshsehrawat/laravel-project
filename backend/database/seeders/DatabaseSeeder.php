<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $location = Location::create([
            'name' => 'Delhi',
            'latitude' => 28.6139,
            'longitude' => 77.2090,
        ]);

        $location->weather()->create([
            'temperature' => 32.5,
            'humidity' => 58,
            'wind_speed' => 12.4,
            'precipitation' => 2.1,
        ]);

        $location = Location::create([
            'name' => 'Mumbai',
            'latitude' => 19.0760,
            'longitude' => 72.8777,
        ]);

        $location->weather()->create([
            'temperature' => 29.8,
            'humidity' => 76,
            'wind_speed' => 18.2,
            'precipitation' => 5.6,
        ]);

        $location = Location::create([
            'name' => 'Bengaluru',
            'latitude' => 12.9716,
            'longitude' => 77.5946,
        ]);

        $location->weather()->create([
            'temperature' => 24.6,
            'humidity' => 68,
            'wind_speed' => 9.8,
            'precipitation' => 1.4,
        ]);

        $location = Location::create([
            'name' => 'Chennai',
            'latitude' => 13.0827,
            'longitude' => 80.2707,
        ]);

        $location->weather()->create([
            'temperature' => 31.2,
            'humidity' => 71,
            'wind_speed' => 15.6,
            'precipitation' => 3.8,
        ]);

        $location = Location::create([
            'name' => 'Kolkata',
            'latitude' => 22.5726,
            'longitude' => 88.3639,
        ]);

        $location->weather()->create([
            'temperature' => 30.4,
            'humidity' => 74,
            'wind_speed' => 11.7,
            'precipitation' => 4.2,
        ]);
    }
}
