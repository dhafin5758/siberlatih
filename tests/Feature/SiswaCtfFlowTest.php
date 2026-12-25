<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiswaCtfFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createSiswa(int $points = 0): User
    {
        $user = User::factory()->create([
            'role' => 'siswa',
        ]);

        StudentProfile::query()->create([
            'user_id' => $user->id,
            'nisn' => '006'.str_pad((string) $user->id, 7, '0', STR_PAD_LEFT),
            'jurusan' => 'TKJ',
            'kelas' => 'XI-1',
            'angkatan' => '2025',
            'total_points' => $points,
        ]);

        return $user;
    }

    private function createMentor(): User
    {
        return User::factory()->create(['role' => 'mentor']);
    }

    public function test_siswa_can_view_published_materials_with_markdown_and_youtube_iframe(): void
    {
        $siswa = $this->createSiswa();
        $mentor = $this->createMentor();
        $category = Category::query()->create(['name' => 'Network Forensics', 'is_active' => true]);

        $published = Material::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Materi Wireshark Publik',
            'content' => "## Judul Materi\n\nGunakan `tcp.port == 23`.",
            'youtube_url' => 'https://www.youtube.com/watch?v=eNHctKMcAuY',
            'status' => 'published',
        ]);

        $draft = Material::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Materi Draft Rahasia',
            'content' => 'Belum rilis',
            'status' => 'draft',
        ]);

        $this->actingAs($siswa)
            ->get(route('siswa.materi.index'))
            ->assertOk()
            ->assertSee('Materi Wireshark Publik')
            ->assertDontSee('Materi Draft Rahasia');

        $this->actingAs($siswa)
            ->get(route('siswa.materi.show', $published))
            ->assertOk()
            ->assertSee('<h2>Judul Materi</h2>', false)
            ->assertSee('https://www.youtube.com/embed/eNHctKMcAuY');

        $this->actingAs($siswa)
            ->get(route('siswa.materi.show', $draft))
            ->assertNotFound();
    }

    public function test_siswa_dashboard_renders_dynamic_challenges_and_materials(): void
    {
        $siswa = $this->createSiswa(100);
        $mentor = $this->createMentor();
        $category = Category::query()->create(['name' => 'Web Exploitation', 'is_active' => true]);

        Material::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Materi Dashboard Dinamis',
            'content' => 'Konten materi aktif.',
            'status' => 'published',
        ]);

        Challenge::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Challenge Dashboard Dinamis',
            'description' => 'Deskripsi soal.',
            'points' => 150,
            'flag_encrypted' => 'FLAG{hidden_from_dashboard}',
            'status' => 'published',
        ]);

        $this->actingAs($siswa)
            ->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertSee($siswa->name)
            ->assertSee('Challenge Dashboard Dinamis')
            ->assertSee('Materi Dashboard Dinamis')
            ->assertDontSee('FLAG{hidden_from_dashboard}');
    }

    public function test_siswa_can_view_published_challenges_without_leaking_flag_and_download_attachment(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('challenges/sample.txt', 'packet data');

        $siswa = $this->createSiswa();
        $mentor = $this->createMentor();
        $category = Category::query()->create(['name' => 'Web Exploitation', 'is_active' => true]);

        $secretFlag = 'FLAG{n3v3r_l34k_th1s_fl4g}';
        $published = Challenge::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Soal Aktif Web',
            'description' => 'Temukan flag pada lampiran.',
            'points' => 150,
            'flag_encrypted' => $secretFlag,
            'attachment_path' => 'challenges/sample.txt',
            'status' => 'published',
        ]);

        $closed = Challenge::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Soal Ditutup',
            'description' => 'Sudah tutup',
            'points' => 100,
            'flag_encrypted' => 'FLAG{closed}',
            'status' => 'closed',
        ]);

        $this->actingAs($siswa)
            ->get(route('siswa.challenges.index'))
            ->assertOk()
            ->assertSee('Soal Aktif Web')
            ->assertDontSee('Soal Ditutup')
            ->assertDontSee($secretFlag);

        $this->actingAs($siswa)
            ->get(route('siswa.challenges.show', $published))
            ->assertOk()
            ->assertSee('Soal Aktif Web')
            ->assertDontSee($secretFlag);

        $this->actingAs($siswa)
            ->get(route('siswa.challenges.show', $closed))
            ->assertNotFound();

        $this->actingAs($siswa)
            ->get(route('siswa.challenges.download', $published))
            ->assertOk()
            ->assertDownload('sample.txt');
    }

    public function test_flag_submission_validates_case_sensitivity_prevents_double_score_and_enforces_rate_limit(): void
    {
        $siswa = $this->createSiswa(50);
        $mentor = $this->createMentor();
        $category = Category::query()->create(['name' => 'Crypto', 'is_active' => true]);

        $challenge = Challenge::query()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
            'title' => 'Crypto Case Sensitive',
            'description' => 'Pecahkan cipher ini.',
            'points' => 200,
            'flag_encrypted' => 'FLAG{Exact_Case_123}',
            'status' => 'published',
        ]);

        // Salah huruf besar/kecil -> 422
        $this->actingAs($siswa)
            ->postJson(route('siswa.challenges.submit-flag', $challenge), [
                'flag' => 'FLAG{exact_case_123}',
            ])
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
                'status' => 'wrong_flag',
            ]);

        $this->postJson(route('siswa.challenges.submit-flag', $challenge), ['flag' => ' FLAG{Exact_Case_123} '])
            ->assertStatus(422)->assertJson(['status' => 'wrong_flag']);

        // Benar exact-match -> 200 & tambah skor
        $this->actingAs($siswa)
            ->postJson(route('siswa.challenges.submit-flag', $challenge), [
                'flag' => 'FLAG{Exact_Case_123}',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'solved',
                'points_awarded' => 200,
                'total_points' => 250,
            ]);

        $profile = StudentProfile::query()->where('user_id', $siswa->id)->first();
        $this->assertSame(250, $profile->total_points);
        $this->assertNotNull($profile->last_solve_at);
        $this->assertDatabaseCount('solves', 1);

        // Kirim ulang pada soal yang sudah solved -> 409 already_solved, poin tidak bertambah
        $this->actingAs($siswa)
            ->postJson(route('siswa.challenges.submit-flag', $challenge), [
                'flag' => 'FLAG{Exact_Case_123}',
            ])
            ->assertStatus(409)
            ->assertJson([
                'success' => false,
                'status' => 'already_solved',
            ]);

        $this->assertSame(250, $profile->fresh()->total_points);
        $this->assertSame(1, Solve::query()->where('user_id', $siswa->id)->count());

        // A solved challenge always returns already_solved; rate limit an unsolved challenge.
        $unsolved = Challenge::factory()->create();
        for ($i = 0; $i < 10; $i++) {
            $this->postJson(route('siswa.challenges.submit-flag', $unsolved), ['flag' => 'wrong'])
                ->assertStatus(422);
        }

        $this->postJson(route('siswa.challenges.submit-flag', $unsolved), ['flag' => 'wrong'])
            ->assertStatus(429)->assertJson(['status' => 'rate_limited']);
        $this->postJson(route('siswa.challenges.submit-flag', $challenge), ['flag' => 'wrong'])
            ->assertStatus(409)->assertJson(['status' => 'already_solved']);
    }
}
