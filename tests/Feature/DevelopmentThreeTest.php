<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\MentorProfile;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Writeup;
use Database\Seeders\CyberContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DevelopmentThreeTest extends TestCase
{
    use RefreshDatabase;

    public function test_leaderboard_orders_tied_scores_by_earliest_solve(): void
    {
        $late = StudentProfile::factory()->create(['total_points' => 500, 'last_solve_at' => '2026-12-01 14:15:00']);
        $early = StudentProfile::factory()->create(['total_points' => 500, 'last_solve_at' => '2026-12-01 14:00:00']);
        $first = StudentProfile::factory()->create(['total_points' => 600, 'last_solve_at' => '2026-12-01 15:00:00']);

        $this->actingAs($late->user)->get(route('siswa.leaderboard'))->assertOk()
            ->assertViewHas('students', fn ($students) => $students->pluck('user_id')->all() === [$first->user_id, $early->user_id, $late->user_id]);
        $this->actingAs(User::factory()->pembina()->create())->get(route('pembina.leaderboard'))->assertOk();
    }

    public function test_writeup_is_final_and_private_to_its_student(): void
    {
        $solve = Solve::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($other)->post(route('siswa.writeups.store', $solve->challenge), ['content' => 'Other'])->assertForbidden();
        $this->actingAs($solve->user)->post(route('siswa.writeups.store', $solve->challenge), [])->assertSessionHasErrors('content');
        $this->actingAs($solve->user)->post(route('siswa.writeups.store', $solve->challenge), ['content' => '<script>alert(1)</script>', 'status' => 'accepted'])->assertRedirect(route('siswa.challenges.show', $solve->challenge));
        $this->assertDatabaseHas('writeups', ['solve_id' => $solve->id, 'status' => 'submitted', 'content' => '<script>alert(1)</script>']);
        $this->post(route('siswa.writeups.store', $solve->challenge), ['content' => 'Replacement'])->assertForbidden();
        $this->get(route('siswa.writeups.show', $solve->id))->assertOk()->assertDontSee('<script>alert(1)</script>', false);
        $this->get(route('siswa.challenges.show', $solve->challenge))->assertOk()->assertSee('Write-up sudah dikirim');
        $this->actingAs($other)->get(route('siswa.writeups.show', $solve->id))->assertForbidden();
        $this->assertDatabaseCount('writeups', 1);
    }

    public function test_approved_mentor_can_review_and_student_can_read_feedback(): void
    {
        $writeup = Writeup::factory()->create();
        $mentor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $pending = MentorProfile::factory()->create(['status' => 'pending'])->user;
        $this->actingAs($pending)->patch(route('mentor.writeups.update', $writeup), ['status' => 'accepted', 'feedback' => 'Good'])->assertRedirect(route('mentor.status'));
        $this->actingAs($writeup->solve->user)->get(route('mentor.writeups.index'))->assertForbidden();
        $this->actingAs($mentor)->get(route('mentor.writeups.index'))->assertOk();
        $this->get(route('mentor.writeups.show', $writeup))->assertOk()->assertSee($writeup->content);
        $this->patch(route('mentor.writeups.update', $writeup), ['status' => 'accepted'])->assertSessionHasErrors('feedback');
        $this->patch(route('mentor.writeups.update', $writeup), ['status' => 'accepted', 'feedback' => 'Metodologi jelas'])->assertRedirect(route('mentor.writeups.show', $writeup));
        $this->assertDatabaseHas('writeups', ['solve_id' => $writeup->solve_id, 'status' => 'accepted', 'reviewed_by' => $mentor->id, 'feedback' => 'Metodologi jelas']);
        $this->assertDatabaseHas('activity_logs', ['user_id' => $mentor->id, 'action' => 'writeup_reviewed', 'target_id' => $writeup->solve_id]);
        $this->patch(route('mentor.writeups.update', $writeup), ['status' => 'needs_revision', 'feedback' => 'Changed'])->assertForbidden();
        $this->actingAs($writeup->solve->user)->get(route('siswa.writeups.show', $writeup))->assertOk()->assertSee('Metodologi jelas');
    }

    public function test_student_registration_and_role_restrictions(): void
    {
        $data = ['name' => 'Siswa Baru', 'email' => 'siswa@example.test', 'nisn' => '1234567890', 'jurusan' => 'TKJ', 'kelas' => 'XI', 'angkatan' => '2026', 'password' => 'password123'];
        $this->post(route('register.siswa.store'), [...$data, 'jurusan' => 'INVALID'])->assertSessionHasErrors('jurusan');
        $this->post(route('register.siswa.store'), $data)->assertRedirect(route('siswa.dashboard'));
        $this->assertDatabaseHas('student_profiles', ['nisn' => '1234567890', 'jurusan' => 'TKJ']);
        foreach (['/pembina/mentor', '/pembina/activity-logs', '/pembina/laporan/progres-siswa', '/mentor/dashboard'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_rejected_mentor_can_resubmit_cv_but_pending_mentor_cannot(): void
    {
        Storage::fake('local');
        $profile = MentorProfile::factory()->create(['status' => 'rejected', 'rejection_reason' => 'CV kurang lengkap', 'cv_path' => 'mentor-cvs/old.pdf']);
        Storage::disk('local')->put($profile->cv_path, 'old');
        $this->actingAs($profile->user)->get(route('mentor.status'))->assertOk()->assertSee('CV kurang lengkap');
        $this->post(route('mentor.status.resubmit'), ['revisi_cv' => UploadedFile::fake()->create('new.pdf', 10, 'application/pdf')])->assertRedirect(route('mentor.status'));
        $profile->refresh();
        $this->assertSame('pending', $profile->status);
        $this->assertNull($profile->rejection_reason);
        Storage::disk('local')->assertExists($profile->cv_path);
        Storage::disk('local')->assertMissing('mentor-cvs/old.pdf');
        $this->actingAs($profile->user->fresh())->post(route('mentor.status.resubmit'), ['revisi_cv' => UploadedFile::fake()->create('again.pdf', 10, 'application/pdf')])->assertForbidden();
    }

    public function test_mentor_can_mark_writeup_needs_revision_and_student_cannot_resubmit(): void
    {
        $writeup = Writeup::factory()->create();
        $mentor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $this->actingAs($mentor)->patch(route('mentor.writeups.update', $writeup), ['status' => 'invalid', 'feedback' => 'Explain'])->assertSessionHasErrors('status');
        $this->patch(route('mentor.writeups.update', $writeup), ['status' => 'needs_revision', 'feedback' => 'Jelaskan langkah kedua'])->assertRedirect(route('mentor.writeups.show', $writeup));
        $this->assertDatabaseHas('writeups', ['solve_id' => $writeup->solve_id, 'status' => 'needs_revision']);
        $this->actingAs($writeup->solve->user)->get(route('siswa.writeups.show', $writeup))->assertOk()->assertSee('Jelaskan langkah kedua');
        $this->post(route('siswa.writeups.store', $writeup->solve->challenge), ['content' => 'Revisi'])->assertForbidden();
    }

    public function test_approved_mentor_can_access_challenge_recap_and_its_exports(): void
    {
        $mentor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $challenge = Challenge::factory()->create(['difficulty' => 'hard', 'points' => 100]);
        $solve = Solve::factory()->create(['challenge_id' => $challenge->id]);
        User::factory()->create();
        $this->actingAs($mentor)->get(route('mentor.laporan.rekap-challenge', ['difficulty' => 'hard']))->assertOk()
            ->assertViewHas('challenges', fn ($rows) => $rows->first()['title'] === $challenge->title && $rows->first()['success_rate'] == 50);
        $pdf = $this->get(route('mentor.laporan.rekap-challenge', ['export' => 'pdf']));
        $pdf->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $xlsx = $this->get(route('mentor.laporan.rekap-challenge', ['export' => 'xlsx']));
        $xlsx->assertOk();
        $this->assertStringStartsWith('PK', $xlsx->streamedContent());
        $this->get(route('pembina.laporan.progres-siswa'))->assertForbidden();
        $this->get(route('pembina.laporan.aktivitas-mentor'))->assertForbidden();
    }

    public function test_seeded_training_covers_all_four_categories_and_attachments(): void
    {
        Storage::fake('public');
        $this->seed(CyberContentSeeder::class);
        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('materials', 4);
        $this->assertDatabaseCount('challenges', 4);
        Storage::disk('public')->assertExists('challenges/capture-telnet-traffic.txt');
        $this->seed(CyberContentSeeder::class);
        $this->assertDatabaseCount('challenges', 4);
    }

    public function test_database_seeder_creates_demo_roles_and_courses_idempotently(): void
    {
        Storage::fake('public');
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('challenges', 4);
        $this->assertDatabaseHas('mentor_profiles', ['status' => 'approved']);
        $this->assertDatabaseHas('student_profiles', ['nisn' => '0000000001']);
    }

    public function test_hiding_challenge_preserves_solve_points_and_writeup_and_logs_actor(): void
    {
        $author = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $editor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $challenge = Challenge::factory()->create(['author_id' => $author->id, 'status' => 'published']);
        $student = StudentProfile::factory()->create(['total_points' => 100]);
        $solve = Solve::factory()->create(['user_id' => $student->user_id, 'challenge_id' => $challenge->id, 'points_awarded' => 100]);
        $writeup = Writeup::factory()->create(['solve_id' => $solve->id]);
        $this->actingAs($student->user)->patch(route('mentor.challenges.toggle-hide', $challenge))->assertForbidden();
        $pembina = User::factory()->pembina()->create();
        $this->actingAs($pembina)->patch(route('mentor.challenges.toggle-hide', $challenge))->assertForbidden();
        $this->actingAs($editor)->patch(route('mentor.challenges.toggle-hide', $challenge))->assertRedirect();
        $this->assertSame('hidden', $challenge->fresh()->status);
        $this->assertSame($author->id, $challenge->fresh()->author_id);
        $this->assertSame(100, $student->fresh()->total_points);
        $this->assertDatabaseHas('solves', ['id' => $solve->id]);
        $this->assertDatabaseHas('writeups', ['solve_id' => $solve->id]);
        $this->actingAs($student->user)->get(route('siswa.challenges.show', $challenge))->assertNotFound();
        $this->get(route('siswa.writeups.show', $writeup))->assertOk();
        $this->actingAs($pembina)->get(route('pembina.activity-logs.index', ['action' => 'challenge_hidden']))->assertOk()->assertSee($editor->name)->assertSee('published')->assertSee('hidden');
    }

    public function test_report_counts_accepted_writeups_and_reviewed_writeups_with_period_filters(): void
    {
        $pembina = User::factory()->pembina()->create();
        $mentor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $student = StudentProfile::factory()->create(['jurusan' => 'TKJ']);
        $solve = Solve::factory()->create(['user_id' => $student->user_id, 'solved_at' => '2026-12-15 11:00:00']);
        Writeup::factory()->create(['solve_id' => $solve->id, 'status' => 'accepted', 'reviewed_by' => $mentor->id, 'reviewed_at' => '2026-12-16 15:00:00']);
        $filters = ['date_from' => '2026-12-01', 'date_to' => '2026-12-31'];
        $this->actingAs($pembina)->get(route('pembina.laporan.progres-siswa', [...$filters, 'jurusan' => 'TKJ']))->assertOk()
            ->assertViewHas('students', fn ($rows) => $rows->first()['accepted_writeups_count'] === 1);
        $this->get(route('pembina.laporan.aktivitas-mentor', $filters))->assertOk()
            ->assertViewHas('mentors', fn ($rows) => $rows->firstWhere('name', $mentor->name)['reviewed_writeups_count'] === 1);
        $this->get(route('pembina.laporan.aktivitas-mentor', ['date_from' => '2026-12-17']))->assertOk()
            ->assertViewHas('mentors', fn ($rows) => $rows->firstWhere('name', $mentor->name)['reviewed_writeups_count'] === 0);
        foreach (['progres-siswa', 'aktivitas-mentor'] as $report) {
            $pdf = $this->get(route('pembina.laporan.'.$report, ['export' => 'pdf']));
            $pdf->assertOk();
            $this->assertStringStartsWith('%PDF-', $pdf->getContent());
            $xlsx = $this->get(route('pembina.laporan.'.$report, ['export' => 'xlsx']));
            $xlsx->assertOk();
            $this->assertStringStartsWith('PK', $xlsx->streamedContent());
        }
    }
}
