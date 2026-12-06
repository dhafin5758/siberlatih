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
                                ->whereNotNull('last_solve_at')
                                ->when(
                                    $profile->last_solve_at !== null,
                                    fn ($q3) => $q3->where('last_solve_at', '<', $profile->last_solve_at)
                                );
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
        $progressPercent = $totalPublishedChallenges > 0
            ? (int) round(($solvedCount / $totalPublishedChallenges) * 100)
            : 0;

        $acceptedWriteupsCount = Writeup::query()
            ->whereHas('solve', fn ($q) => $q->where('user_id', $user->id))
            ->where('status', 'accepted')
            ->count();

        $pendingWriteupsCount = Writeup::query()
            ->whereHas('solve', fn ($q) => $q->where('user_id', $user->id))
            ->where('status', 'pending')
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
