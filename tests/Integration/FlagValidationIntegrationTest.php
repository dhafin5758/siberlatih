<?php

namespace Tests\Integration;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\FlagValidationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlagValidationIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function createStudentWithChallenge(string $flag = 'CTF{integration_ok}', int $points = 150): array
    {
        $student = User::factory()->create([
            'role' => 'siswa',
        ]);

        StudentProfile::query()->create([
            'user_id' => $student->id,
            'nisn' => '2026001',
            'jurusan' => 'RPL',
            'total_points' => 0,
        ]);

        $mentor = User::factory()->create([
            'role' => 'mentor',
        ]);

        $category = Category::query()->create([
            'name' => 'Web Security',
            'slug' => 'web-security',
            'type' => 'challenge',
        ]);

        $challenge = Challenge::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Integration SQLi',
            'slug' => 'integration-sqli',
            'description' => 'Test challenge description',
            'difficulty' => 'easy',
            'points' => $points,
            'flag_encrypted' => $flag,
            'status' => 'published',
        ]);

        return [$student, $challenge];
    }

    public function test_valid_flag_records_solve_updates_points_and_logs_activity(): void
    {
        [$student, $challenge] = $this->createStudentWithChallenge('CTF{valid_flag}', 200);
        $service = app(FlagValidationService::class);

        $result = $service->submit($student, $challenge, 'CTF{valid_flag}');

        $this->assertTrue($result['success']);
        $this->assertSame('solved', $result['status']);
        $this->assertSame(200, $result['http_code']);
        $this->assertSame(200, $result['points_awarded']);
        $this->assertSame(200, $result['total_points']);

        $this->assertDatabaseHas(Solve::class, [
            'user_id' => $student->id,
            'challenge_id' => $challenge->id,
            'points_awarded' => 200,
        ]);

        $this->assertDatabaseHas(StudentProfile::class, [
            'user_id' => $student->id,
            'total_points' => 200,
        ]);

        $this->assertDatabaseHas(ActivityLog::class, [
            'user_id' => $student->id,
            'action' => 'flag_solved',
            'target_id' => $challenge->id,
        ]);
    }

    public function test_wrong_flag_does_not_record_solve_or_update_points(): void
    {
        [$student, $challenge] = $this->createStudentWithChallenge('CTF{exact_case}', 100);
        $service = app(FlagValidationService::class);

        $result = $service->submit($student, $challenge, 'CTF{EXACT_CASE}');

        $this->assertFalse($result['success']);
        $this->assertSame('wrong_flag', $result['status']);
        $this->assertSame(422, $result['http_code']);
        $this->assertDatabaseCount(Solve::class, 0);
        $this->assertDatabaseHas(StudentProfile::class, [
            'user_id' => $student->id,
            'total_points' => 0,
        ]);
    }

    public function test_duplicate_flag_submission_is_rejected(): void
    {
        [$student, $challenge] = $this->createStudentWithChallenge('CTF{once}', 100);
        $service = app(FlagValidationService::class);

        $first = $service->submit($student, $challenge, 'CTF{once}');
        $second = $service->submit($student, $challenge, 'CTF{once}');

        $this->assertTrue($first['success']);
        $this->assertFalse($second['success']);
        $this->assertSame('already_solved', $second['status']);
        $this->assertSame(409, $second['http_code']);
        $this->assertDatabaseCount(Solve::class, 1);
    }
}
