<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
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

        $latestChallenges = Challenge::query()
            ->select(['id', 'category_id', 'author_id', 'title', 'description', 'points', 'status', 'created_at'])
            ->with(['category:id,name'])
            ->withCount('solves')
            ->where('status', 'published')
            ->latest()
            ->limit(4)
            ->get();

        $latestMaterials = Material::query()
            ->with(['category:id,name', 'author:id,name'])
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
            'latestChallenges' => $latestChallenges,
            'latestMaterials' => $latestMaterials,
            'solvedChallengeIds' => $solvedChallengeIds,
        ]);
    }
}
