<?php

namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<StudentProfile> */
class StudentProfileFactory extends Factory
{
    protected $model = StudentProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nisn' => fake()->unique()->numerify('##########'),
            'jurusan' => fake()->randomElement(['TKJ', 'RPL']),
            'kelas' => fake()->randomElement(['X', 'XI', 'XII']),
            'angkatan' => (string) fake()->numberBetween(2020, (int) date('Y')),
            'total_points' => 0,
            'last_solve_at' => null,
        ];
    }
}
