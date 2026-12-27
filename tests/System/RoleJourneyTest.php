<?php

namespace Tests\System;

use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\MentorProfile;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleJourneyTest extends TestCase
{
    use RefreshDatabase;

    public function test_mentor_logs_in_creates_content_and_student_can_access_it(): void
    {
        $mentor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $category = Category::factory()->create(['is_active' => true]);
        $student = StudentProfile::factory()->create()->user;
        $this->post(route('login.store'), ['identifier' => $mentor->email, 'password' => 'password'])->assertRedirect(route('mentor.dashboard'));
        $this->get(route('mentor.dashboard'))->assertOk();
        $this->post(route('mentor.materi.store'), [
            'category_id' => $category->id, 'title' => 'Materi System', 'content' => 'Belajar CTF', 'status' => 'published',
        ])->assertRedirect(route('mentor.materi.index'));
        $material = Material::query()->where('title', 'Materi System')->firstOrFail();
        $this->post(route('mentor.challenges.store'), [
            'category_id' => $category->id, 'title' => 'Challenge System', 'description' => 'Pecahkan soal',
            'points' => 100, 'flag' => 'FLAG{system}', 'status' => 'published', 'material_ids' => [$material->id],
        ])->assertRedirect(route('mentor.challenges.index'));
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.store'), ['identifier' => $student->email, 'password' => 'password'])->assertRedirect(route('siswa.dashboard'));
        $this->get(route('siswa.materi.index'))->assertOk()->assertSee('Materi System');
        $this->get(route('siswa.challenges.index'))->assertOk()->assertSee('Challenge System')->assertDontSee('FLAG{system}');
        $this->get(route('mentor.dashboard'))->assertForbidden();
    }

    public function test_pembina_logs_in_approves_mentor_checks_reports_and_logs_out(): void
    {
        $pembina = User::factory()->pembina()->create();
        Storage::fake('local');
        Storage::disk('local')->put('mentor-cvs/test.pdf', "%PDF-1.4\n%%EOF\n");
        $profile = MentorProfile::factory()->create(['status' => 'pending', 'cv_path' => 'mentor-cvs/test.pdf']);
        $this->post(route('login.store'), ['identifier' => $pembina->email, 'password' => 'password'])->assertRedirect(route('pembina.dashboard'));
        $this->get(route('pembina.dashboard'))->assertOk();
        $this->post(route('pembina.categories.store'), ['name' => 'Category System'])->assertRedirect(route('pembina.categories.index'));
        $this->get(route('pembina.mentor.index'))->assertOk()->assertSee($profile->user->name);
        $this->patch(route('pembina.mentor.update', $profile), ['decision' => 'approve', 'version' => $profile->reviewVersion()])->assertRedirect();
        $this->assertSame('approved', $profile->fresh()->status);
        $this->get(route('pembina.activity-logs.index'))->assertOk()->assertSee('Menyetujui pengajuan mentor');
        $this->get(route('pembina.siswa.index'))->assertOk();
        foreach (['progres-siswa', 'rekap-challenge', 'aktivitas-mentor'] as $report) {
            $this->get(route('pembina.laporan.'.$report))->assertOk();
        }
        $pdf = $this->get(route('pembina.laporan.progres-siswa', ['export' => 'pdf']));
        $pdf->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $xlsx = $this->get(route('pembina.laporan.progres-siswa', ['export' => 'xlsx']));
        $xlsx->assertOk();
        $this->assertStringStartsWith('PK', $xlsx->streamedContent());
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_student_solves_challenge_submits_writeup_and_receives_mentor_feedback(): void
    {
        $student = StudentProfile::factory()->create()->user;
        $mentor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $challenge = Challenge::factory()->create(['flag_encrypted' => 'FLAG{review}', 'points' => 100]);
        $this->post(route('login.store'), ['identifier' => $student->email, 'password' => 'password'])->assertRedirect(route('siswa.dashboard'));
        $this->postJson(route('siswa.challenges.submit-flag', $challenge), ['flag' => 'FLAG{review}'])->assertOk()->assertJson(['status' => 'solved', 'total_points' => 100]);
        $this->get(route('siswa.leaderboard'))->assertOk()->assertSee($student->name);
        $this->post(route('siswa.writeups.store', $challenge), ['content' => 'System solution'])->assertRedirect();
        $writeup = Solve::query()->where('user_id', $student->id)->where('challenge_id', $challenge->id)->firstOrFail()->writeup;
        $this->post(route('logout'))->assertRedirect();
        $this->post(route('login.store'), ['identifier' => $mentor->email, 'password' => 'password'])->assertRedirect(route('mentor.dashboard'));
        $this->get(route('mentor.writeups.show', $writeup))->assertOk()->assertSee('System solution');
        $this->patch(route('mentor.writeups.update', $writeup), ['status' => 'accepted', 'feedback' => 'System feedback'])->assertRedirect();
        $this->post(route('logout'))->assertRedirect();
        $this->post(route('login.store'), ['identifier' => $student->email, 'password' => 'password'])->assertRedirect(route('siswa.dashboard'));
        $this->get(route('siswa.writeups.show', $writeup))->assertOk()->assertSee('System feedback')->assertSee('Diterima');
        $this->post(route('siswa.writeups.store', $challenge), ['content' => 'Second'])->assertForbidden();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
