<?php

namespace Database\Factories;

use App\Models\Solve;
use App\Models\Writeup;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Writeup> */
class WriteupFactory extends Factory
{
    protected $model = Writeup::class;

    public function definition(): array
    {
        return [
            'solve_id' => Solve::factory(),
            'content' => fake()->paragraphs(3, true),
            'status' => 'submitted',
            'feedback' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ];
    }
}
