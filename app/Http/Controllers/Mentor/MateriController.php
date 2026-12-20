<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\StoreMaterialRequest;
use App\Http\Requests\Mentor\UpdateMaterialRequest;
use App\Models\Category;
use App\Models\Material;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MateriController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLogs) {}

    public function index(Request $request): View
    {
        $query = Material::query()
            ->with(['category', 'author', 'editor'])
            ->latest('updated_at');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('mentor.materi.index', [
            'materials' => $query->get(),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('mentor.materi.create', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $actor = $request->user();

        $material = DB::transaction(function () use ($data, $actor): Material {
            $material = Material::query()->create([
                'category_id' => $data['category_id'],
                'author_id' => $actor->id,
                'updated_by' => $actor->id,
                'title' => $data['title'],
                'content' => $data['content'],
                'youtube_url' => $data['youtube_url'] ?? null,
                'status' => $data['status'],
            ]);

            $action = $material->status === 'published' ? 'material_published' : 'material_created';
            $this->activityLogs->log($actor, $action, $material, ['title' => $material->title, 'status' => $material->status]);

            return $material;
        });

        return redirect()
            ->route('mentor.materi.index')
            ->with('status', "Materi \"{$material->title}\" berhasil dibuat.");
    }

    public function edit(Material $material): View
    {
        return view('mentor.materi.edit', [
            'material' => $material->load(['category', 'author', 'editor']),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateMaterialRequest $request, Material $material): RedirectResponse
    {
        $data = $request->validated();
        $actor = $request->user();

        $material = DB::transaction(function () use ($material, $data, $actor): Material {
            $material = Material::query()->lockForUpdate()->findOrFail($material->getKey());
            $previousStatus = $material->status;
            $material->update([
                'category_id' => $data['category_id'],
                'updated_by' => $actor->id,
                'title' => $data['title'],
                'content' => $data['content'],
                'youtube_url' => $data['youtube_url'] ?? null,
                'status' => $data['status'],
            ]);

            $action = $previousStatus !== 'published' && $material->status === 'published'
                ? 'material_published'
                : 'material_updated';

            $this->activityLogs->log($actor, $action, $material, [
                'title' => $material->title,
                'status' => $material->status,
                'collaborative_edit' => $material->author_id !== $actor->id,
            ]);

            return $material;
        });

        return redirect()
            ->route('mentor.materi.index')
            ->with('status', "Materi \"{$material->title}\" berhasil diperbarui.");
    }

    public function toggleHide(Request $request, Material $material): RedirectResponse
    {
        $actor = $request->user();

        $material = DB::transaction(function () use ($material, $actor): Material {
            $material = Material::query()->lockForUpdate()->findOrFail($material->getKey());
            $newStatus = $material->status === 'hidden' ? 'published' : 'hidden';
            $material->update(['status' => $newStatus, 'updated_by' => $actor->id]);

            $action = $newStatus === 'hidden' ? 'material_hidden' : 'material_unhidden';
            $this->activityLogs->log($actor, $action, $material, ['title' => $material->title, 'status' => $newStatus]);

            return $material;
        });

        $label = $material->status === 'hidden' ? 'disembunyikan' : 'ditampilkan kembali';

        return redirect()
            ->route('mentor.materi.index')
            ->with('status', "Materi \"{$material->title}\" berhasil {$label}.");
    }
}
