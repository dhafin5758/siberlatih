<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MateriController extends Controller
{
    public function index(Request $request): View
    {
        $categoryId = $request->integer('category');
        $search = $request->string('search')->trim()->toString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $materials = Material::query()
            ->with(['category:id,name', 'author:id,name'])
            ->withCount(['challenges' => fn ($query) => $query->where('challenges.status', 'published')])
            ->where('status', 'published')
            ->when($categoryId > 0, fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower($search).'%']))
            ->latest()
            ->get();

        return view('siswa.materi.index', [
            'categories' => $categories,
            'materials' => $materials,
            'selectedCategory' => $categoryId,
            'search' => $search,
        ]);
    }

    public function show(Request $request, Material $material): View
    {
        abort_if($material->status !== 'published', 404);

        $material->load([
            'category:id,name',
            'author:id,name',
            'challenges' => fn ($q) => $q
                ->select(['challenges.id', 'challenges.title', 'challenges.points', 'challenges.difficulty', 'challenges.status'])
                ->where('challenges.status', 'published')->learningOrder(),
        ]);

        $renderedContent = Str::markdown($material->content, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return view('siswa.materi.show', [
            'material' => $material,
            'renderedContent' => $renderedContent,
            'youtubeEmbedUrl' => $this->toYoutubeEmbedUrl($material->youtube_url),
            'solvedChallengeIds' => $request->user()->solves()->whereIn('challenge_id', $material->challenges->modelKeys())->pluck('challenge_id')->all(),
        ]);
    }

    private function toYoutubeEmbedUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([A-Za-z0-9_-]{11})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/'.$matches[1];
        }

        return null;
    }
}
