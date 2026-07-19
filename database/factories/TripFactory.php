<?php

namespace Database\Factories;

use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TripFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => rtrim(fake()->sentence(rand(2, 5)), '.'),
            'description' => fake()->paragraph(),
            'location_name' => fake()->city(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'cost_rub' => fake()->numberBetween(5000, 120000),
            'rating_transport' => fake()->numberBetween(1, 5),
            'rating_safety' => fake()->numberBetween(1, 5),
            'rating_population' => fake()->numberBetween(1, 5),
            'rating_vegetation' => fake()->numberBetween(1, 5),
        ];
    }
}
