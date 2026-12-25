<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Material> */
class MaterialFactory extends Factory
{
    protected $model = Material::class;

    public function definition(): array
    {
        $mentor = User::factory()->mentor();

        return [
            'category_id' => Category::factory(),
            'author_id' => $mentor,
            'updated_by' => $mentor,
            'title' => fake()->sentence(4),
            'content' => fake()->paragraphs(3, true),
            'youtube_url' => null,
            'status' => 'published',
        ];
    }
}
