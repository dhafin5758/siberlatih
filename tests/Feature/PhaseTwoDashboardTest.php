<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\Material;
use App\Models\MentorProfile;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Writeup;
use App\Services\ActivityLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseTwoDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_dashboard_counts_database_records_and_shows_recent_activity(): void
    {
        $this->withoutVite();
        $pembina = User::factory()->pembina()->create();
        $candidate = $this->createMentor('pending');
        $approved = $this->createMentor('approved');
        $student = StudentProfile::factory()->create()->user;
        $challenge = Challenge::factory()->create(['author_id' => $approved->id, 'title' => 'Challenge audit terbaru']);
        Challenge::factory()->create(['status' => 'hidden']);
        Solve::factory()->create(['user_id' => $student->id, 'challenge_id' => $challenge->id]);
        app(ActivityLogService::class)->log($approved, 'challenge_published', $challenge, ['title' => $challenge->title]);

        $this->actingAs($pembina)->get(route('pembina.dashboard'))
            ->assertOk()
            ->assertViewHas('stats', [
                'Siswa terdaftar' => 1,
                'Pengajuan mentor tertunda' => 1,
                'Challenge dipublikasikan' => 1,
                'Total penyelesaian challenge' => 1,
            ])
            ->assertSee($candidate->name)
            ->assertSee('Challenge audit terbaru');
    }

    public function test_mentor_dashboard_counts_only_content_the_mentor_authored(): void
    {
        $this->withoutVite();
        $mentor = $this->createMentor('approved');
        $otherMentor = $this->createMentor('approved');
        $student = User::factory()->create();
        $own = Challenge::factory()->create(['author_id' => $mentor->id, 'updated_by' => $otherMentor->id, 'title' => 'Challenge milik mentor yang masuk']);
        $anotherOwn = Challenge::factory()->create(['author_id' => $mentor->id, 'status' => 'draft']);
        $other = Challenge::factory()->create(['author_id' => $otherMentor->id, 'updated_by' => $mentor->id, 'title' => 'Challenge eksklusif mentor lain']);
        Material::factory()->create(['author_id' => $mentor->id]);
        Material::factory()->create(['author_id' => $otherMentor->id]);

        $ownSolve = Solve::factory()->create(['user_id' => $student->id, 'challenge_id' => $own->id]);
        Solve::factory()->create(['user_id' => $student->id, 'challenge_id' => $anotherOwn->id]);
        $otherSolve = Solve::factory()->create(['challenge_id' => $other->id]);
        foreach ([$ownSolve, $otherSolve] as $solve) {
            $writeup = Writeup::factory()->make(['solve_id' => $solve->id, 'status' => 'submitted']);
            Writeup::query()->insert($writeup->getAttributes());
        }

        $this->actingAs($mentor)->get(route('mentor.dashboard'))
            ->assertOk()
            ->assertViewHas('stats', [
                'Challenge dipublikasikan' => 1,
                'Modul materi dibuat' => 1,
                'Write-up menunggu evaluasi' => 1,
                'Siswa yang menyelesaikan challenge' => 1,
            ])
            ->assertSee('Challenge milik mentor yang masuk')
            ->assertDontSee('Challenge eksklusif mentor lain');
    }

    public function test_pending_mentor_cannot_open_either_dashboard(): void
    {
        $this->actingAs($this->createMentor('pending'));

        $this->get(route('mentor.dashboard'))->assertRedirectToRoute('mentor.status');
        $this->get(route('pembina.dashboard'))->assertForbidden();
    }

    private function createMentor(string $status): User
    {
        $mentor = User::factory()->mentor()->create();
        $profile = MentorProfile::factory()->make([
            'user_id' => $mentor->id,
            'status' => $status,
            'created_at' => now(),
        ]);
        MentorProfile::query()->insert($profile->getAttributes());

        return $mentor;
    }
}
