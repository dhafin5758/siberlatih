<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\MentorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createApprovedMentor(string $email = 'mentor1@smkn4.id'): User
    {
        $user = User::factory()->create([
            'role' => 'mentor',
            'email' => $email,
        ]);

        MentorProfile::factory()->create([
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        return $user;
    }

    public function test_pembina_can_crud_categories_and_non_pembina_is_forbidden(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        $mentor = $this->createApprovedMentor();

        // Non-pembina blocked
        $this->actingAs($mentor)->get(route('pembina.categories.index'))->assertForbidden();

        // Create
        $this->actingAs($pembina)
            ->post(route('pembina.categories.store'), ['name' => 'Reverse Engineering'])
            ->assertRedirect(route('pembina.categories.index'));

        $category = Category::query()->where('name', 'Reverse Engineering')->firstOrFail();
        $this->assertTrue($category->is_active);

        // Update
        $this->actingAs($pembina)
            ->put(route('pembina.categories.update', $category), ['name' => 'Binary & Reverse'])
            ->assertRedirect(route('pembina.categories.index'));

        $this->assertSame('Binary & Reverse', $category->fresh()->name);

        // Toggle active
        $this->actingAs($pembina)
            ->patch(route('pembina.categories.toggle', $category))
            ->assertRedirect(route('pembina.categories.index'));

        $this->assertFalse($category->fresh()->is_active);

        // Delete empty category
        $this->actingAs($pembina)
            ->delete(route('pembina.categories.destroy', $category))
            ->assertRedirect(route('pembina.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_pembina_cannot_delete_category_used_by_material_or_challenge(): void
    {
        $pembina = User::factory()->create(['role' => 'pembina']);
        $mentor = $this->createApprovedMentor();
        $category = Category::factory()->create(['name' => 'Forensics', 'is_active' => true]);

        Material::factory()->create([
            'category_id' => $category->id,
            'author_id' => $mentor->id,
            'updated_by' => $mentor->id,
        ]);

        $this->actingAs($pembina)
            ->delete(route('pembina.categories.destroy', $category))
            ->assertRedirect(route('pembina.categories.index'))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_mentor_can_crud_material_collaborate_without_changing_author_and_toggle_hide(): void
    {
        $mentor1 = $this->createApprovedMentor('mentor1@smkn4.id');
        $mentor2 = $this->createApprovedMentor('mentor2@smkn4.id');
        $category = Category::factory()->create(['name' => 'Web Exploitation', 'is_active' => true]);

        // Mentor 1 creates draft material
        $this->actingAs($mentor1)
            ->post(route('mentor.materi.store'), [
                'category_id' => $category->id,
                'title' => 'Pengenalan SQL Injection',
                'content' => '## Dasar SQLi',
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'status' => 'draft',
            ])
            ->assertRedirect(route('mentor.materi.index'));

        $material = Material::query()->where('title', 'Pengenalan SQL Injection')->firstOrFail();
        $this->assertSame($mentor1->id, $material->author_id);
        $this->assertSame($mentor1->id, $material->updated_by);
        $this->assertSame('draft', $material->status);

        // Mentor 2 edits collaboratively (BR-05: author_id stays mentor1, updated_by becomes mentor2)
        $this->actingAs($mentor2)
            ->put(route('mentor.materi.update', $material), [
                'category_id' => $category->id,
                'title' => 'Pengenalan SQL Injection (Revisi)',
                'content' => '## Dasar SQLi + Mitigasi',
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'status' => 'published',
            ])
            ->assertRedirect(route('mentor.materi.index'));

        $material->refresh();
        $this->assertSame($mentor1->id, $material->author_id);
        $this->assertSame($mentor2->id, $material->updated_by);
        $this->assertSame('published', $material->status);

        // Toggle Hide -> Unhide
        $this->actingAs($mentor2)
            ->patch(route('mentor.materi.toggle-hide', $material))
            ->assertRedirect(route('mentor.materi.index'));
        $this->assertSame('hidden', $material->fresh()->status);

        $this->actingAs($mentor1)
            ->patch(route('mentor.materi.toggle-hide', $material))
            ->assertRedirect(route('mentor.materi.index'));
        $this->assertSame('published', $material->fresh()->status);

        $this->assertTrue(ActivityLog::query()->where('action', 'material_hidden')->exists());
        $this->assertTrue(ActivityLog::query()->where('action', 'material_unhidden')->exists());
    }

    public function test_mentor_can_crud_challenge_with_attachment_pivot_collaboration_close_and_hide(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $mentor1 = $this->createApprovedMentor('mentor1@smkn4.id');
        $mentor2 = $this->createApprovedMentor('mentor2@smkn4.id');
        $category = Category::factory()->create(['name' => 'Network Forensics', 'is_active' => true]);
        $material = Material::factory()->create([
            'category_id' => $category->id,
            'author_id' => $mentor1->id,
            'updated_by' => $mentor1->id,
            'status' => 'published',
        ]);

        // Create challenge with attachment and linked material
        $this->actingAs($mentor1)
            ->post(route('mentor.challenges.store'), [
                'category_id' => $category->id,
                'title' => 'PCAP Credential Leak',
                'description' => 'Temukan flag di paket TCP.',
                'points' => 250,
                'flag' => 'FLAG{pcap_secret_2026}',
                'status' => 'published',
                'attachment' => UploadedFile::fake()->create('capture.pcap', 12),
                'material_ids' => [$material->id],
            ])
            ->assertRedirect(route('mentor.challenges.index'));

        $challenge = Challenge::query()->where('title', 'PCAP Credential Leak')->firstOrFail();
        $this->assertSame($mentor1->id, $challenge->author_id);
        $this->assertSame('FLAG{pcap_secret_2026}', $challenge->flag_encrypted);
        $this->assertNotNull($challenge->attachment_path);
        Storage::disk('local')->assertExists($challenge->attachment_path);
        Storage::disk('public')->assertMissing($challenge->attachment_path);
        $this->assertTrue($challenge->materials()->whereKey($material->id)->exists());

        // Mentor 2 collaborative edit without changing flag or author_id
        $this->actingAs($mentor2)
            ->put(route('mentor.challenges.update', $challenge), [
                'category_id' => $category->id,
                'title' => 'PCAP Credential Leak v2',
                'description' => 'Temukan flag di paket TCP (updated).',
                'points' => 300,
                'flag' => '',
                'status' => 'published',
                'material_ids' => [$material->id],
            ])
            ->assertRedirect(route('mentor.challenges.index'));

        $challenge->refresh();
        $this->assertSame($mentor1->id, $challenge->author_id);
        $this->assertSame($mentor2->id, $challenge->updated_by);
        $this->assertSame('FLAG{pcap_secret_2026}', $challenge->flag_encrypted);
        $this->assertSame(300, $challenge->points);

        // Close challenge
        $this->actingAs($mentor2)
            ->patch(route('mentor.challenges.close', $challenge))
            ->assertRedirect(route('mentor.challenges.index'));
        $this->assertSame('closed', $challenge->fresh()->status);

        // Hide & Unhide challenge
        $this->actingAs($mentor1)
            ->patch(route('mentor.challenges.toggle-hide', $challenge))
            ->assertRedirect(route('mentor.challenges.index'));
        $this->assertSame('hidden', $challenge->fresh()->status);

        $this->assertTrue(ActivityLog::query()->where('action', 'challenge_closed')->exists());
        $this->assertTrue(ActivityLog::query()->where('action', 'challenge_hidden')->exists());
    }
}
