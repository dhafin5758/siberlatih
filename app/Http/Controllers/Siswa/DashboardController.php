<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\Solve;
use App\Models\StudentProfile;
use App\Models\Writeup;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studentProfile;

        $totalPoints = (int) ($profile?->total_points ?? 0);
        $totalStudents = StudentProfile::query()->count();

        $rank = 1;
        if ($profile) {
            $rank = StudentProfile::query()
                ->where(function ($q) use ($profile): void {
                    $q->where('total_points', '>', $profile->total_points)
                        ->orWhere(function ($q2) use ($profile): void {
                            $q2->where('total_points', $profile->total_points)
                                ->where(function ($tie) use ($profile): void {
                                    if ($profile->last_solve_at === null) {
                                        $tie->whereNotNull('last_solve_at')
                                            ->orWhere(fn ($same) => $same->whereNull('last_solve_at')->where('user_id', '<', $profile->user_id));
                                    } else {
                                        $tie->where('last_solve_at', '<', $profile->last_solve_at)
                                            ->orWhere(fn ($same) => $same->where('last_solve_at', $profile->last_solve_at)->where('user_id', '<', $profile->user_id));
                                    }
                                });
                        });
                })
                ->count() + 1;
        }

        $solvedChallengeIds = Solve::query()
            ->where('user_id', $user->id)
            ->pluck('challenge_id')
            ->all();

        $totalPublishedChallenges = Challenge::query()
            ->where('status', 'published')
            ->count();

        $solvedCount = count($solvedChallengeIds);
        $publishedSolvedCount = Challenge::query()->where('status', 'published')->whereIn('id', $solvedChallengeIds)->count();
        $progressPercent = $totalPublishedChallenges > 0
            ? (int) round(($publishedSolvedCount / $totalPublishedChallenges) * 100)
            : 0;

        $acceptedWriteupsCount = Writeup::query()
            ->whereHas('solve', fn ($q) => $q->where('user_id', $user->id))
            ->where('status', 'accepted')
            ->count();

        $pendingWriteupsCount = Writeup::query()
            ->whereHas('solve', fn ($q) => $q->where('user_id', $user->id))
            ->where('status', 'submitted')
            ->count();

        $recommendedChallenges = Challenge::query()
            ->select(['id', 'category_id', 'title', 'points', 'difficulty', 'status'])
            ->with(['category:id,name', 'materials' => fn ($query) => $query->select('materials.id', 'materials.title')->where('materials.status', 'published')->orderBy('materials.id')])
            ->where('status', 'published')
            ->whereNotIn('id', $solvedChallengeIds)
            ->learningOrder()
            ->limit(4)
            ->get();

        $nextChallenge = $recommendedChallenges->first();
        $nextMaterial = $nextChallenge?->materials->first();
        if ($nextChallenge && ! $nextMaterial) {
            $nextMaterial = Material::query()->select('id', 'title')
                ->where('status', 'published')->where('category_id', $nextChallenge->category_id)
                ->orderBy('id')->first();
        }

        $categories = Category::query()->where('is_active', true)
            ->withCount([
                'materials as published_materials_count' => fn ($query) => $query->where('status', 'published'),
                'challenges as published_challenges_count' => fn ($query) => $query->where('status', 'published'),
                'challenges as solved_challenges_count' => fn ($query) => $query->where('status', 'published')->whereIn('id', $solvedChallengeIds),
            ])
            ->orderBy('name')->get();

        $writeupsToSubmit = Solve::query()->where('user_id', $user->id)
            ->whereDoesntHave('writeup')->whereHas('challenge', fn ($query) => $query->where('status', 'published'))
            ->count();

        $reviewedWriteups = Writeup::query()->whereHas('solve', fn ($query) => $query->where('user_id', $user->id))
            ->whereIn('status', ['accepted', 'needs_revision'])
            ->select('solve_id', 'status', 'reviewed_at')
            ->with('solve.challenge:id,title')->latest('reviewed_at')->limit(2)->get();

        $latestMaterials = Material::query()
            ->select(['id', 'category_id', 'title', 'youtube_url', 'created_at'])
            ->with('category:id,name')
            ->where('status', 'published')
            ->latest()
            ->limit(3)
            ->get();

        return view('siswa.dashboard', [
            'user' => $user,
            'profile' => $profile,
            'totalPoints' => $totalPoints,
            'rank' => $rank,
            'totalStudents' => max($totalStudents, 1),
            'solvedCount' => $solvedCount,
            'totalPublishedChallenges' => $totalPublishedChallenges,
            'progressPercent' => $progressPercent,
            'acceptedWriteupsCount' => $acceptedWriteupsCount,
            'pendingWriteupsCount' => $pendingWriteupsCount,
            'recommendedChallenges' => $recommendedChallenges,
            'nextChallenge' => $nextChallenge,
            'nextMaterial' => $nextMaterial,
            'categories' => $categories,
            'publishedSolvedCount' => $publishedSolvedCount,
            'writeupsToSubmit' => $writeupsToSubmit,
            'reviewedWriteups' => $reviewedWriteups,
            'latestMaterials' => $latestMaterials,
        ]);
    }
}
