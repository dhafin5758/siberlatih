<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\MentorProfile;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembinaReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_pembina_cannot_access_reports(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($siswa)->get(route('pembina.laporan.progres-siswa'))->assertForbidden();
        $this->actingAs($siswa)->get(route('pembina.laporan.rekap-challenge'))->assertForbidden();
        $this->actingAs($siswa)->get(route('pembina.laporan.aktivitas-mentor'))->assertForbidden();
    }

    public function test_rpt01_student_progress_filter_and_exports_pdf_and_xlsx(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        $mentor = User::factory()->create(['role' => 'mentor']);
        $category = Category::factory()->create(['name' => 'Web Exploitation', 'is_active' => true]);

        $challenge = Challenge::factory()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'points' => 200,
            'status' => 'published',
        ]);

        $siswaRpl = User::factory()->create(['name' => 'Siswa RPL', 'role' => 'siswa']);
        StudentProfile::factory()->create([
            'user_id' => $siswaRpl->id,
            'jurusan' => 'RPL',
            'kelas' => 'XI-RPL-1',
            'angkatan' => 2025,
            'total_points' => 200,
        ]);

        $siswaTkj = User::factory()->create(['name' => 'Siswa TKJ', 'role' => 'siswa']);
        StudentProfile::factory()->create([
            'user_id' => $siswaTkj->id,
            'jurusan' => 'TKJ',
            'kelas' => 'XI-TKJ-1',
            'angkatan' => 2025,
            'total_points' => 0,
        ]);

        Solve::query()->create([
            'user_id' => $siswaRpl->id,
            'challenge_id' => $challenge->id,
            'points_awarded' => 200,
            'solved_at' => now(),
        ]);

        $this->actingAs($pembina)
            ->get(route('pembina.laporan.progres-siswa', ['jurusan' => 'RPL']))
            ->assertOk()
            ->assertSee('Siswa RPL')
            ->assertDontSee('Siswa TKJ');

        $pdfResponse = $this->actingAs($pembina)
            ->get(route('pembina.laporan.progres-siswa', ['jurusan' => 'RPL', 'export' => 'pdf']));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $xlsxResponse = $this->actingAs($pembina)
            ->get(route('pembina.laporan.progres-siswa', ['jurusan' => 'RPL', 'export' => 'xlsx']));
        $xlsxResponse->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $xlsxResponse->headers->get('content-type'));
    }

    public function test_rpt02_challenge_recap_filter_and_exports_pdf_and_xlsx(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        $mentor = User::factory()->create(['name' => 'Mentor Forensics', 'role' => 'mentor']);
        $category = Category::factory()->create(['name' => 'Forensics', 'is_active' => true]);

        Challenge::factory()->create([
            'title' => 'Challenge Easy',
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'points' => 100,
            'status' => 'published',
        ]);

        Challenge::factory()->create([
            'title' => 'Challenge Hard',
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'points' => 400,
            'status' => 'published',
        ]);

        $this->actingAs($pembina)
            ->get(route('pembina.laporan.rekap-challenge', ['difficulty' => 'hard']))
            ->assertOk()
            ->assertSee('Challenge Hard')
            ->assertDontSee('Challenge Easy');

        $this->actingAs($pembina)
            ->get(route('pembina.laporan.rekap-challenge', ['export' => 'pdf']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $xlsxResponse = $this->actingAs($pembina)
            ->get(route('pembina.laporan.rekap-challenge', ['export' => 'xlsx']));
        $xlsxResponse->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $xlsxResponse->headers->get('content-type'));
    }

    public function test_rpt03_mentor_activity_filter_and_exports_pdf_and_xlsx(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        $category = Category::factory()->create(['is_active' => true]);

        $mentorAlumni = User::factory()->create(['name' => 'Mentor Alumni', 'role' => 'mentor']);
        MentorProfile::factory()->create([
            'user_id' => $mentorAlumni->id,
            'mentor_type' => 'alumni',
            'status' => 'approved',
        ]);

        $mentorGuru = User::factory()->create(['name' => 'Mentor Guru', 'role' => 'mentor']);
        MentorProfile::factory()->create([
            'user_id' => $mentorGuru->id,
            'mentor_type' => 'guru',
            'status' => 'approved',
        ]);

        Material::factory()->create([
            'category_id' => $category->id,
            'author_id' => $mentorAlumni->id,
            'updated_by' => $mentorAlumni->id,
        ]);

        ActivityLog::query()->create([
            'user_id' => $mentorAlumni->id,
            'action' => 'material_created',
            'target_type' => Material::class,
            'target_id' => 1,
            'meta' => [],
        ]);

        $this->actingAs($pembina)
            ->get(route('pembina.laporan.aktivitas-mentor', ['mentor_type' => 'alumni']))
            ->assertOk()
            ->assertSee('Mentor Alumni')
            ->assertDontSee('Mentor Guru');

        $this->actingAs($pembina)
            ->get(route('pembina.laporan.aktivitas-mentor', ['mentor_type' => 'alumni', 'export' => 'pdf']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $xlsxResponse = $this->actingAs($pembina)
            ->get(route('pembina.laporan.aktivitas-mentor', ['mentor_type' => 'alumni', 'export' => 'xlsx']));
        $xlsxResponse->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $xlsxResponse->headers->get('content-type'));
    }
}
