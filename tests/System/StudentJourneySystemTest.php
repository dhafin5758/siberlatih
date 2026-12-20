<?php

namespace Tests\System;

use App\Models\Category;
use App\Models\Challenge;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentJourneySystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_solve_challenge_and_logout(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);

        $category = Category::query()->create([
            'name' => 'Cryptography',
            'is_active' => true,
        ]);

        $challenge = Challenge::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Caesar Cipher',
            'description' => 'Decode the secret message.',
            'points' => 100,
            'flag_encrypted' => 'CTF{caesar_decoded}',
            'status' => 'published',
        ]);

        // 1. Register as a student
        $registerResponse = $this->post('/auth/register-siswa', [
            'name' => 'Siswa System Test',
            'email' => 'siswa.system@example.com',
            'password' => 'Password123!',
            'nisn' => '0069988776',
            'jurusan' => 'TKJ',
            'kelas' => 'XI-1',
            'angkatan' => '2025',
        ]);

        $registerResponse->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticated();

        // 2. Visit dashboard
        $dashboardResponse = $this->get('/siswa/dashboard');
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Caesar Cipher');

        // 3. Submit flag
        $submitResponse = $this->postJson("/siswa/challenges/{$challenge->id}/submit-flag", [
            'flag' => 'CTF{caesar_decoded}',
        ]);

        $submitResponse->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'solved',
                'points_awarded' => 100,
                'total_points' => 100,
            ]);

        // 4. Logout
        $logoutResponse = $this->post('/auth/logout');
        $logoutResponse->assertRedirect('/auth/login');
        $this->assertGuest();
    }
}
