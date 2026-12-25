<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $students = StudentProfile::query()
            ->whereHas('user', fn ($query) => $query->where('role', 'siswa'))
            ->with(['user' => fn ($query) => $query->withCount('solves')])
            ->orderByDesc('total_points')
            ->orderByRaw('CASE WHEN last_solve_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('last_solve_at')
            ->orderBy('user_id')
            ->get();

        return view('siswa.leaderboard', ['students' => $students]);
    }
}
