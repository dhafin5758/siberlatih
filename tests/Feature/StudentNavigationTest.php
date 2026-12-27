<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Writeup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_guides_new_student_to_published_material_for_easiest_unsolved_challenge(): void
    {
        $student = StudentProfile::factory()->create()->user;
        $category = Category::factory()->create(['is_active' => true]);
        $easy = Challenge::factory()->create(['category_id' => $category->id, 'title' => 'Easy first', 'difficulty' => 'easy', 'points' => 400]);
        $hard = Challenge::factory()->create(['category_id' => $category->id, 'title' => 'Hard later', 'difficulty' => 'hard', 'points' => 10]);
        $guide = Material::factory()->create(['category_id' => $category->id, 'title' => 'Published guide', 'status' => 'published']);
        $draft = Material::factory()->create(['category_id' => $category->id, 'title' => 'Private guide', 'status' => 'draft']);
        $easy->materials()->attach([$draft->id, $guide->id]);
        $this->actingAs($student)->get(route('siswa.dashboard'))->assertOk()
            ->assertViewHas('nextChallenge', fn ($challenge) => $challenge->id === $easy->id)
            ->assertViewHas('nextMaterial', fn ($material) => $material->id === $guide->id)
            ->assertSee('Mulai belajar')->assertSee(route('siswa.materi.show', $guide))
            ->assertDontSee('Private guide');

        Solve::factory()->create(['user_id' => $student->id, 'challenge_id' => $easy->id]);
        $this->get(route('siswa.dashboard'))->assertOk()
            ->assertViewHas('nextChallenge', fn ($challenge) => $challenge->id === $hard->id)
            ->assertViewHas('progressPercent', 50)->assertViewHas('writeupsToSubmit', 1);
    }

    public function test_challenge_filters_combine_difficulty_category_and_solve_status(): void
    {
        $student = StudentProfile::factory()->create()->user;
        $category = Category::factory()->create(['is_active' => true]);
        $legacyEasy = Challenge::factory()->create(['category_id' => $category->id, 'points' => 150, 'difficulty' => null]);
        $explicitEasy = Challenge::factory()->create(['category_id' => $category->id, 'points' => 300, 'difficulty' => 'easy']);
        $hard = Challenge::factory()->create(['category_id' => $category->id, 'points' => 50, 'difficulty' => 'hard']);
        $solved = Challenge::factory()->create(['category_id' => $category->id, 'difficulty' => 'easy']);
        Solve::factory()->create(['user_id' => $student->id, 'challenge_id' => $solved->id]);
        Challenge::factory()->create(['category_id' => $category->id, 'difficulty' => 'easy', 'status' => 'hidden']);

        $this->actingAs($student)->get(route('siswa.challenges.index', ['category' => $category->id, 'difficulty' => 'easy', 'status' => 'unsolved']))
            ->assertOk()->assertViewHas('challenges', fn ($challenges) => $challenges->modelKeys() === [$legacyEasy->id, $explicitEasy->id])
            ->assertSee($legacyEasy->title)->assertSee($explicitEasy->title)->assertDontSee($hard->title);
    }

    public function test_material_shows_only_published_linked_practice_and_solve_state(): void
    {
        $student = StudentProfile::factory()->create()->user;
        $material = Material::factory()->create();
        $active = Challenge::factory()->create(['title' => 'Related solved', 'category_id' => $material->category_id]);
        $draft = Challenge::factory()->create(['title' => 'Hidden related practice', 'category_id' => $material->category_id, 'status' => 'draft']);
        $material->challenges()->attach([$active->id, $draft->id]);
        Solve::factory()->create(['user_id' => $student->id, 'challenge_id' => $active->id]);
        $this->actingAs($student)->get(route('siswa.materi.show', $material))->assertOk()
            ->assertSee('Related solved')->assertSee('Lihat hasil')->assertDontSee('Hidden related practice');
    }

    public function test_writeup_workspace_shows_only_own_submissions_and_preserves_closed_challenge_feedback(): void
    {
        $student = StudentProfile::factory()->create()->user;
        $todo = Solve::factory()->create(['user_id' => $student->id]);
        $closed = Challenge::factory()->create(['title' => 'My previous challenge', 'status' => 'closed']);
        $solve = Solve::factory()->create(['user_id' => $student->id, 'challenge_id' => $closed->id]);
        $writeup = Writeup::factory()->create(['solve_id' => $solve->id, 'status' => 'accepted', 'feedback' => 'Clear explanation']);
        $otherChallenge = Challenge::factory()->create(['title' => 'Another student private work']);
        Solve::factory()->create(['challenge_id' => $otherChallenge->id]);

        $this->actingAs($student)->get(route('siswa.writeups.index'))->assertOk()
            ->assertViewHas('groups', fn ($groups) => $groups->get('todo')->modelKeys() === [$todo->id] && $groups->get('reviewed')->modelKeys() === [$solve->id])
            ->assertSee(route('siswa.challenges.show', $todo->challenge).'#writeup')
            ->assertSee('My previous challenge')->assertSee(route('siswa.writeups.show', $writeup))
            ->assertDontSee('Another student private work');
        $this->get(route('siswa.writeups.show', $writeup))->assertOk()->assertSee('Clear explanation');
        $this->actingAs(User::factory()->mentor()->create())->get(route('siswa.writeups.index'))->assertForbidden();
    }
}
