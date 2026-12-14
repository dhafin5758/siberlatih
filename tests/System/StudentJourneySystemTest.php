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
            'slug' => 'cryptography',
            'type' => 'challenge',
        ]);

        $challenge = Challenge::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Caesar Cipher',
            'slug' => 'caesar-cipher',
            'description' => 'Decode the secret message.',
            'difficulty' => 'easy',
            'points' => 100,
            'flag_encrypted' => 'CTF{caesar_decoded}',
            'status' => 'published',
        ]);

        // 1. Register as a student
        $registerResponse = $this->post('/register/siswa', [
            'name' => 'Siswa System Test',
            'email' => 'siswa.system@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'nisn' => '99887766',
            'jurusan' => 'TKJ',
        ]);

        $registerResponse->assertRedirect('/siswa/dashboard');
        $this->assertAuthenticated();

        // 2. Visit dashboard
        $dashboardResponse = $this->get('/siswa/dashboard');
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Caesar Cipher');

        // 3. Submit flag
        $submitResponse = $this->postJson("/siswa/challenges/{$challenge->slug}/submit-flag", [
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
        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/');
        $this->assertGuest();
    }
}
