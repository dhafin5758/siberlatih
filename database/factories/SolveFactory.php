<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Solve;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Solve> */
class SolveFactory extends Factory
{
    protected $model = Solve::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'challenge_id' => Challenge::factory(),
            'solved_at' => now(),
            'points_awarded' => fake()->numberBetween(10, 500),
        ];
    }
}
