<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Solve;
use App\Models\Writeup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $mentor = $request->user();
        $authoredChallengeIds = $mentor->authoredChallenges()->select('challenges.id');

        return view('mentor.dashboard', [
            'mentorName' => $mentor->name,
            'stats' => [
                'Challenge dipublikasikan' => $mentor->authoredChallenges()->where('status', 'published')->count(),
                'Modul materi dibuat' => $mentor->authoredMaterials()->count(),
                'Write-up menunggu evaluasi' => Writeup::query()
                    ->where('status', 'submitted')
                    ->whereHas('solve', fn (Builder $query): Builder => $query->whereIn('challenge_id', $authoredChallengeIds))
                    ->count(),
                'Siswa yang menyelesaikan challenge' => Solve::query()
                    ->whereIn('challenge_id', $authoredChallengeIds)
                    ->distinct()
                    ->count('user_id'),
            ],
            'recentChallenges' => $mentor->authoredChallenges()
                ->select(['id', 'author_id', 'title', 'status'])
                ->withCount('solves')
                ->latest('updated_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
