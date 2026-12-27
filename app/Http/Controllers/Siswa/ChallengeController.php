<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Solve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChallengeController extends Controller
{
    private const PUBLIC_COLUMNS = [
        'id',
        'category_id',
        'author_id',
        'updated_by',
        'title',
        'description',
        'points',
        'attachment_path',
        'difficulty',
        'external_url',
        'status',
        'created_at',
        'updated_at',
    ];

    public function index(Request $request): View
    {
        $categoryId = $request->integer('category');
        $statusFilter = $request->string('status', 'all')->toString();
        $difficultyFilter = $request->string('difficulty', 'all')->toString();
        $search = $request->string('search')->trim()->toString();
        $statusFilter = in_array($statusFilter, ['all', 'solved', 'unsolved'], true) ? $statusFilter : 'all';
        $difficultyFilter = in_array($difficultyFilter, ['all', 'easy', 'medium', 'hard'], true) ? $difficultyFilter : 'all';
        $userId = $request->user()->id;

        $solves = Solve::query()
            ->where('user_id', $userId)
            ->get(['challenge_id', 'points_awarded'])->keyBy('challenge_id');
        $solvedChallengeIds = $solves->keys()->all();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['challenges' => fn ($q) => $q->where('status', 'published')])
            ->orderBy('name')
            ->get();

        $challenges = Challenge::query()
            ->select(self::PUBLIC_COLUMNS)
            ->with('category:id,name')
            ->withCount(['materials' => fn ($query) => $query->where('materials.status', 'published')])
            ->where('status', 'published')
            ->when($categoryId > 0, fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower($search).'%']))
            ->when($statusFilter === 'solved', fn ($q) => $q->whereIn('id', $solvedChallengeIds))
            ->when($statusFilter === 'unsolved', fn ($q) => $q->whereNotIn('id', $solvedChallengeIds))
            ->when($difficultyFilter !== 'all', fn ($query) => $query->atDifficulty($difficultyFilter))
            ->learningOrder()
            ->get();

        $totalPublished = Challenge::query()->where('status', 'published')->count();

        return view('siswa.challenges.index', [
            'categories' => $categories,
            'challenges' => $challenges,
            'solvedChallengeIds' => $solvedChallengeIds,
            'solves' => $solves,
            'selectedCategory' => $categoryId,
            'statusFilter' => $statusFilter,
            'difficultyFilter' => $difficultyFilter,
            'search' => $search,
            'totalPublished' => $totalPublished,
        ]);
    }

    public function show(Request $request, Challenge $challenge): View
    {
        abort_if($challenge->status !== 'published', 404);

        $challenge->makeHidden('flag_encrypted');
        $challenge->load([
            'category:id,name',
            'author:id,name',
            'materials' => fn ($q) => $q
                ->select(['materials.id', 'materials.title', 'materials.status'])
                ->where('materials.status', 'published'),
        ]);
        $userSolve = Solve::query()->with('writeup')
            ->where('user_id', $request->user()->id)
            ->where('challenge_id', $challenge->id)
            ->first();

        $renderedDescription = Str::markdown($challenge->description, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return view('siswa.challenges.show', [
            'challenge' => $challenge,
            'renderedDescription' => $renderedDescription,
            'userSolve' => $userSolve,
        ]);
    }

    public function download(Challenge $challenge): StreamedResponse
    {
        abort_if($challenge->status !== 'published', 404);
        abort_if(empty($challenge->attachment_path), 404);
        $disk = Storage::disk(str_starts_with($challenge->attachment_path, 'challenge-attachments/') ? 'local' : 'public');
        abort_unless($disk->exists($challenge->attachment_path), 404);

        return $disk->download($challenge->attachment_path);
    }
}
