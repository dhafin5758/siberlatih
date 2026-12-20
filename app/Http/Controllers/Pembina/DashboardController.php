<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Challenge;
use App\Models\MentorProfile;
use App\Models\Solve;
use App\Models\StudentProfile;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $pendingMentors = MentorProfile::query()->where('status', 'pending');

        return view('pembina.dashboard', [
            'stats' => [
                'Siswa terdaftar' => StudentProfile::query()->count(),
                'Pengajuan mentor tertunda' => (clone $pendingMentors)->count(),
                'Challenge dipublikasikan' => Challenge::query()->where('status', 'published')->count(),
                'Total penyelesaian challenge' => Solve::query()->count(),
            ],
            'pendingMentors' => $pendingMentors
                ->with('user:id,name')
                ->latest()
                ->orderByDesc('user_id')
                ->limit(5)
                ->get(['user_id', 'mentor_type', 'created_at']),
            'recentActivity' => ActivityLog::query()
                ->with('user:id,name')
                ->latest()
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
