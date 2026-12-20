<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\MentorProfile;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembinaGovernanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_rejection_resubmission_approval_and_deactivation(): void
    {
        $this->withoutVite();
        $disk = Storage::fake('local');
        $pembina = User::factory()->pembina()->create();
        $this->post(route('register.mentor.store'), [
            'name' => 'Calon Mentor',
            'email' => 'calon@example.test',
            'mentor_type' => 'guru',
            'password' => 'test-password',
            'cv_file' => $this->pdf(),
        ])->assertRedirectToRoute('mentor.status');
        $mentor = User::query()->where('email', 'calon@example.test')->firstOrFail();
        $profile = $mentor->mentorProfile;
        $oldPath = $profile->cv_path;

        $this->assertSame($mentor->id, $profile->getKey());
        $this->get(route('pembina.mentor.cv', $profile))->assertForbidden();
        $this->actingAs($pembina)->get(route('pembina.mentor.index'))->assertOk()->assertSee('Calon Mentor');
        $this->get(route('pembina.mentor.cv', $profile))->assertDownload('CV-mentor-'.$mentor->id.'.pdf');
        $detailUrl = route('pembina.mentor.show', $profile);
        $statusUrl = route('pembina.mentor.update', $profile);
        $version = $profile->reviewVersion();
        $this->from($detailUrl)
            ->patch($statusUrl, ['decision' => 'reject', 'version' => $version, 'reason' => '   '])
            ->assertSessionHasErrors('reason');
        $this->assertDatabaseCount('activity_logs', 0);

        $this->patch($statusUrl, ['decision' => 'reject', 'version' => $version, 'reason' => 'Tambahkan portofolio.'])
            ->assertRedirect($detailUrl);
        $this->actingAs($mentor->fresh())->get(route('mentor.status'))->assertOk()->assertSee('Tambahkan portofolio.');
        $this->post(route('mentor.status.resubmit'), ['revisi_cv' => $this->pdf()])->assertRedirectToRoute('mentor.status');

        $profile->refresh();
        $this->assertSame('pending', $profile->status);
        $this->assertNull($profile->rejection_reason);
        $this->assertNull($profile->reviewed_by);
        $this->assertNull($profile->reviewed_at);
        $this->assertNotSame($oldPath, $profile->cv_path);
        $disk->assertMissing($oldPath)->assertExists($profile->cv_path);

        $this->actingAs($pembina)->from($detailUrl)
            ->patch($statusUrl, ['decision' => 'approve', 'version' => $version])
            ->assertSessionHasErrors('decision');
        $this->patch($statusUrl, ['decision' => 'approve', 'version' => $profile->reviewVersion()])
            ->assertRedirect($detailUrl);
        $this->actingAs($mentor->fresh())->get(route('mentor.dashboard'))->assertOk();
        $this->actingAs($pembina)->patch($statusUrl, ['decision' => 'deactivate'])->assertRedirect($detailUrl);
        $this->actingAs($mentor->fresh())->get(route('mentor.dashboard'))->assertRedirectToRoute('mentor.status');

        $this->assertDatabaseHas('mentor_profiles', ['user_id' => $mentor->id, 'status' => 'inactive']);
        foreach (['mentor_rejected', 'mentor_approved', 'mentor_deactivated'] as $action) {
            $this->assertDatabaseHas('activity_logs', [
                'user_id' => $pembina->id, 'action' => $action, 'target_type' => MentorProfile::class, 'target_id' => $mentor->id,
            ]);
        }
    }

    public function test_failed_resubmission_preserves_previous_record_and_cv(): void
    {
        $disk = Storage::fake('local');
        $mentor = User::factory()->mentor()->create();
        $oldPath = 'mentor-cvs/old.pdf';
        $disk->put($oldPath, 'previous PDF');
        MentorProfile::factory()->create(['user_id' => $mentor->id, 'cv_path' => $oldPath, 'status' => 'rejected']);
        MentorProfile::updating(fn (): bool => false);

        $this->actingAs($mentor)->post(route('mentor.status.resubmit'), ['revisi_cv' => $this->pdf()])->assertServerError();

        $this->assertDatabaseHas('mentor_profiles', ['user_id' => $mentor->id, 'cv_path' => $oldPath, 'status' => 'rejected']);
        $this->assertSame([$oldPath], $disk->allFiles('mentor-cvs'));
    }

    public function test_pembina_can_filter_students_and_logs_while_other_roles_cannot_access_them(): void
    {
        $this->withoutVite();
        $pembina = User::factory()->pembina()->create();
        $tkj = User::factory()->create(['name' => 'Siswa Target TKJ']);
        StudentProfile::factory()->create(['user_id' => $tkj->id, 'jurusan' => 'TKJ']);
        $rpl = User::factory()->create(['name' => 'Siswa Pembanding RPL']);
        StudentProfile::factory()->create(['user_id' => $rpl->id, 'jurusan' => 'RPL']);
        $category = Category::factory()->create();
        $logging = app(ActivityLogService::class);
        $logging->log($pembina, 'category_created', $category, ['name' => 'Rincian dibuat']);
        $logging->log($pembina, 'category_updated', $category, ['name' => 'Rincian diedit']);

        $this->actingAs($tkj)->get(route('pembina.siswa.index'))->assertForbidden();
        $this->get(route('pembina.activity-logs.index'))->assertForbidden();
        $this->actingAs($pembina)->get(route('pembina.siswa.index', ['jurusan' => 'RPL']))
            ->assertOk()->assertSee('Siswa Pembanding RPL')->assertDontSee('Siswa Target TKJ');
        $this->get(route('pembina.activity-logs.index', ['action' => 'category_updated']))
            ->assertOk()->assertSee('Rincian diedit')->assertDontSee('Rincian dibuat');
        $this->assertDatabaseCount(ActivityLog::class, 2);
    }

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\n%%EOF\n");
    }
}
