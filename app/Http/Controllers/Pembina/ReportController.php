<?php

namespace App\Http\Controllers\Pembina;

use App\Exports\ChallengeRecapExport;
use App\Exports\MentorActivityExport;
use App\Exports\StudentProgressExport;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Writeup;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function studentProgress(Request $request): View|Response|StreamedResponse
    {
        $request->validate([
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', ...($request->filled('date_from') ? ['after_or_equal:date_from'] : [])],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);
        $filters = [
            'jurusan' => $request->string('jurusan')->toString(),
            'kelas' => $request->string('kelas')->toString(),
            'angkatan' => $request->string('angkatan')->toString(),
            'category_id' => $request->string('category_id')->toString(),
            'date_from' => $request->string('date_from')->toString(),
            'date_to' => $request->string('date_to')->toString(),
        ];

        $students = $this->buildStudentProgressRows($filters);

        $export = $request->string('export')->lower()->toString();
        if ($export === 'xlsx') {
            return (new StudentProgressExport($students))->download('rekap-progres-siswa.xlsx');
        }
        if ($export === 'pdf') {
            return Pdf::loadView('exports.pdf.progres-siswa', [
                'students' => $students,
                'filters' => $filters,
            ])->download('rekap-progres-siswa.pdf');
        }

        return view('pembina.laporan.progres-siswa', [
            'students' => $students,
            'filters' => $filters,
            'categories' => Category::query()->orderBy('name')->get(),
            'kelasList' => StudentProfile::query()->select('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
            'angkatanList' => StudentProfile::query()->select('angkatan')->distinct()->orderByDesc('angkatan')->pluck('angkatan'),
        ]);
    }

    public function challengeRecap(Request $request): View|Response|StreamedResponse
    {
        $request->validate([
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', ...($request->filled('date_from') ? ['after_or_equal:date_from'] : [])],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);
        $filters = [
            'category_id' => $request->string('category_id')->toString(),
            'difficulty' => $request->string('difficulty')->toString(),
            'mentor_id' => $request->string('mentor_id')->toString(),
            'date_from' => $request->string('date_from')->toString(),
            'date_to' => $request->string('date_to')->toString(),
        ];

        $challenges = $this->buildChallengeRecapRows($filters);

        $export = $request->string('export')->lower()->toString();
        if ($export === 'xlsx') {
            return (new ChallengeRecapExport($challenges))->download('rekap-challenge.xlsx');
        }
        if ($export === 'pdf') {
            return Pdf::loadView('exports.pdf.rekap-challenge', [
                'challenges' => $challenges,
                'filters' => $filters,
            ])->download('rekap-challenge.pdf');
        }

        return view('pembina.laporan.rekap-challenge', [
            'challenges' => $challenges,
            'filters' => $filters,
            'reportRoute' => $request->route()->getName(),
            'categories' => Category::query()->orderBy('name')->get(),
            'mentors' => User::query()->where('role', 'mentor')->orderBy('name')->get(),
        ]);
    }

    public function mentorActivity(Request $request): View|Response|StreamedResponse
    {
        $request->validate([
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', ...($request->filled('date_from') ? ['after_or_equal:date_from'] : [])],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);
        $filters = [
            'mentor_type' => $request->string('mentor_type')->toString(),
            'date_from' => $request->string('date_from')->toString(),
            'date_to' => $request->string('date_to')->toString(),
        ];

        $mentors = $this->buildMentorActivityRows($filters);

        $export = $request->string('export')->lower()->toString();
        if ($export === 'xlsx') {
            return (new MentorActivityExport($mentors))->download('rekap-aktivitas-mentor.xlsx');
        }
        if ($export === 'pdf') {
            return Pdf::loadView('exports.pdf.aktivitas-mentor', [
                'mentors' => $mentors,
                'filters' => $filters,
            ])->download('rekap-aktivitas-mentor.pdf');
        }

        return view('pembina.laporan.aktivitas-mentor', [
            'mentors' => $mentors,
            'filters' => $filters,
        ]);
    }

    /**
     * @param  array<string, string>  $filters
     * @return Collection<int, array<string, mixed>>
     */
    private function buildStudentProgressRows(array $filters): Collection
    {
        $query = User::query()
            ->where('role', 'siswa')
            ->with(['studentProfile', 'solves.writeup', 'solves' => function ($q) use ($filters): void {
                if ($filters['category_id'] !== '') {
                    $q->whereHas('challenge', fn ($cq) => $cq->where('category_id', (int) $filters['category_id']));
                }
                if ($filters['date_from'] !== '') {
                    $q->whereDate('solved_at', '>=', $filters['date_from']);
                }
                if ($filters['date_to'] !== '') {
                    $q->whereDate('solved_at', '<=', $filters['date_to']);
                }
            }])
            ->whereHas('studentProfile', function ($q) use ($filters): void {
                if ($filters['jurusan'] !== '') {
                    $q->where('jurusan', $filters['jurusan']);
                }
                if ($filters['kelas'] !== '') {
                    $q->where('kelas', $filters['kelas']);
                }
                if ($filters['angkatan'] !== '') {
                    $q->where('angkatan', (int) $filters['angkatan']);
                }
            })
            ->orderBy('name');

        return $query->get()->map(function (User $student): array {
            $profile = $student->studentProfile;
            $solves = $student->solves;
            $lastSolve = $solves->max('solved_at');

            return [
                'name' => $student->name,
                'nisn' => $profile?->nisn ?? '-',
                'jurusan' => $profile?->jurusan ?? '-',
                'kelas' => $profile?->kelas ?? '-',
                'angkatan' => $profile?->angkatan ?? '-',
                'solves_count' => $solves->count(),
                'accepted_writeups_count' => $solves->filter(fn ($solve) => $solve->writeup?->status === 'accepted')->count(),
                'points_total' => (int) $solves->sum('points_awarded'),
                'last_solve_at' => $lastSolve ? (string) $lastSolve : null,
            ];
        })->sortByDesc('points_total')->values();
    }

    /**
     * @param  array<string, string>  $filters
     * @return Collection<int, array<string, mixed>>
     */
    private function buildChallengeRecapRows(array $filters): Collection
    {
        $query = Challenge::query()
            ->with(['category', 'author'])
            ->withCount(['solves' => function ($q) use ($filters): void {
                if ($filters['date_from'] !== '') {
                    $q->whereDate('solved_at', '>=', $filters['date_from']);
                }
                if ($filters['date_to'] !== '') {
                    $q->whereDate('solved_at', '<=', $filters['date_to']);
                }
            }])
            ->latest('created_at');

        if ($filters['category_id'] !== '') {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if ($filters['mentor_id'] !== '') {
            $query->where('author_id', (int) $filters['mentor_id']);
        }

        if (in_array($filters['difficulty'], ['easy', 'medium', 'hard'], true)) {
            $query->where(function ($difficultyQuery) use ($filters): void {
                $difficultyQuery->where('difficulty', $filters['difficulty'])
                    ->orWhere(function ($legacyQuery) use ($filters): void {
                        $legacyQuery->whereNull('difficulty');
                        match ($filters['difficulty']) {
                            'easy' => $legacyQuery->where('points', '<=', 150),
                            'medium' => $legacyQuery->whereBetween('points', [151, 300]),
                            'hard' => $legacyQuery->where('points', '>', 300),
                        };
                    });
            });
        }

        if ($filters['date_from'] !== '') {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if ($filters['date_to'] !== '') {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $studentCount = User::query()->where('role', 'siswa')->count();

        return $query->get()->map(function (Challenge $challenge) use ($studentCount): array {
            $difficulty = $challenge->difficultyLabel();

            return [
                'title' => $challenge->title,
                'category' => $challenge->category?->name ?? '-',
                'difficulty' => $difficulty,
                'points' => $challenge->points,
                'status' => $challenge->status,
                'author' => $challenge->author?->name ?? '-',
                'solves_count' => $challenge->solves_count,
                'success_rate' => $studentCount > 0 ? round(100 * $challenge->solves_count / $studentCount, 2) : 0,
                'created_at' => $challenge->created_at?->format('Y-m-d') ?? '-',
            ];
        });
    }

    /**
     * @param  array<string, string>  $filters
     * @return Collection<int, array<string, mixed>>
     */
    private function buildMentorActivityRows(array $filters): Collection
    {
        $query = User::query()
            ->where('role', 'mentor')
            ->with('mentorProfile')
            ->orderBy('name');

        if ($filters['mentor_type'] !== '') {
            $query->whereHas('mentorProfile', fn ($q) => $q->where('mentor_type', $filters['mentor_type']));
        }

        return $query->get()->map(function (User $mentor) use ($filters): array {
            $materialsQuery = Material::query()->where('author_id', $mentor->id);
            $challengesQuery = Challenge::query()->where('author_id', $mentor->id);
            $activitiesQuery = ActivityLog::query()->where('user_id', $mentor->id);
            $reviewsQuery = Writeup::query()->where('reviewed_by', $mentor->id);

            if ($filters['date_from'] !== '') {
                $materialsQuery->whereDate('created_at', '>=', $filters['date_from']);
                $challengesQuery->whereDate('created_at', '>=', $filters['date_from']);
                $activitiesQuery->whereDate('created_at', '>=', $filters['date_from']);
                $reviewsQuery->whereDate('reviewed_at', '>=', $filters['date_from']);
            }
            if ($filters['date_to'] !== '') {
                $materialsQuery->whereDate('created_at', '<=', $filters['date_to']);
                $challengesQuery->whereDate('created_at', '<=', $filters['date_to']);
                $activitiesQuery->whereDate('created_at', '<=', $filters['date_to']);
                $reviewsQuery->whereDate('reviewed_at', '<=', $filters['date_to']);
            }

            return [
                'name' => $mentor->name,
                'email' => $mentor->email,
                'mentor_type' => $mentor->mentorProfile?->mentor_type ?? '-',
                'status' => $mentor->mentorProfile?->status ?? '-',
                'materials_count' => $materialsQuery->count(),
                'challenges_count' => $challengesQuery->count(),
                'activities_count' => $activitiesQuery->count(),
                'reviewed_writeups_count' => $reviewsQuery->count(),
            ];
        });
    }
}
