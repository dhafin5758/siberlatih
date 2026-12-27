<?php

namespace Tests\Integration;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\MentorProfile;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use App\Policies\WriteupPolicy;
use App\Services\FlagValidationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_challenge_material_relationship_and_collaboration_preserve_original_author(): void
    {
        $author = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $editor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $category = Category::factory()->create();
        $material = Material::factory()->create(['author_id' => $author->id, 'category_id' => $category->id]);
        $challenge = Challenge::factory()->create(['author_id' => $author->id, 'category_id' => $category->id]);
        $this->actingAs($editor)->put(route('mentor.challenges.update', $challenge), [
            'category_id' => $category->id, 'title' => 'Updated challenge', 'description' => 'Updated', 'points' => 150,
            'status' => 'published', 'material_ids' => [$material->id],
        ])->assertRedirect(route('mentor.challenges.index'));
        $challenge->refresh();
        $this->assertSame($author->id, $challenge->author_id);
        $this->assertSame($editor->id, $challenge->updated_by);
        $this->assertTrue($challenge->materials()->whereKey($material->id)->exists());
        $this->assertTrue($material->challenges()->whereKey($challenge->id)->exists());
        $this->assertDatabaseHas('activity_logs', ['user_id' => $editor->id, 'target_id' => $challenge->id, 'action' => 'challenge_updated']);
    }

    public function test_solve_enables_one_final_writeup_and_links_mentor_review(): void
    {
        $student = StudentProfile::factory()->create()->user;
        $mentor = MentorProfile::factory()->create(['status' => 'approved'])->user;
        $challenge = Challenge::factory()->create(['flag_encrypted' => 'FLAG{test}', 'points' => 100]);
        $this->assertTrue(app(FlagValidationService::class)->submit($student, $challenge, 'FLAG{test}')['success']);
        $solve = Solve::query()->where('user_id', $student->id)->where('challenge_id', $challenge->id)->firstOrFail();
        $policy = new WriteupPolicy;
        $this->assertTrue($policy->submit($student, $solve));
        $this->actingAs($student)->post(route('siswa.writeups.store', $challenge), ['content' => 'Solution'])->assertRedirect();
        $writeup = $solve->writeup()->firstOrFail();
        $this->assertFalse($policy->submit($student, $solve));
        $this->actingAs($mentor)->patch(route('mentor.writeups.update', $writeup), ['status' => 'accepted', 'feedback' => 'Good work'])->assertRedirect();
        $writeup->refresh();
        $this->assertSame($mentor->id, $writeup->reviewer->id);
        $this->assertSame('accepted', $writeup->status);
        $this->assertDatabaseHas('activity_logs', ['user_id' => $mentor->id, 'action' => 'writeup_reviewed', 'target_id' => $solve->id]);
    }

    public function test_mentor_approval_is_linked_to_pembina_and_reported_in_activity_log(): void
    {
        $pembina = User::factory()->pembina()->create();
        Storage::fake('local');
        Storage::disk('local')->put('mentor-cvs/test.pdf', "%PDF-1.4\n%%EOF\n");
        $profile = MentorProfile::factory()->create(['status' => 'pending', 'cv_path' => 'mentor-cvs/test.pdf']);
        $this->actingAs($pembina)->patch(route('pembina.mentor.update', $profile), [
            'decision' => 'approve', 'version' => $profile->reviewVersion(),
        ])->assertRedirect();
        $profile->refresh();
        $this->assertSame('approved', $profile->status);
        $this->assertSame($pembina->id, $profile->reviewer->id);
        $log = ActivityLog::query()->where('action', 'mentor_approved')->firstOrFail();
        $this->assertSame($pembina->id, $log->user->id);
        $this->assertSame($profile->user_id, $log->target->getKey());
    }
}
