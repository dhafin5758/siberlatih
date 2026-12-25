<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Challenge;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Challenge> */
class ChallengeFactory extends Factory
{
    protected $model = Challenge::class;

    public function definition(): array
    {
        $mentor = User::factory()->mentor();

        return [
            'category_id' => Category::factory(),
            'author_id' => $mentor,
            'updated_by' => $mentor,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(2, true),
            'points' => fake()->numberBetween(10, 500),
            'flag_encrypted' => fake()->bothify('SIBERLATIH{????????????}'),
            'attachment_path' => null,
            'status' => 'published',
        ];
    }
}
