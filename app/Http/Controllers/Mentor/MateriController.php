<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\StoreMaterialRequest;
use App\Http\Requests\Mentor\UpdateMaterialRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MateriController extends Controller
{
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
        $userId = $request->user()->id;

        $material = Material::query()->create([
            'category_id' => $data['category_id'],
            'author_id' => $userId,
            'updated_by' => $userId,
            'title' => $data['title'],
            'content' => $data['content'],
            'youtube_url' => $data['youtube_url'] ?? null,
            'status' => $data['status'],
        ]);

        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $material->status === 'published' ? 'material_published' : 'material_created',
            'target_type' => Material::class,
            'target_id' => $material->id,
            'meta' => ['title' => $material->title, 'status' => $material->status],
        ]);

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
        $userId = $request->user()->id;
        $previousStatus = $material->status;

        // BR-05: Kolaborasi mentor tidak pernah mengubah author_id
        $material->update([
            'category_id' => $data['category_id'],
            'updated_by' => $userId,
            'title' => $data['title'],
            'content' => $data['content'],
            'youtube_url' => $data['youtube_url'] ?? null,
            'status' => $data['status'],
        ]);

        $action = $previousStatus !== 'published' && $material->status === 'published'
            ? 'material_published'
            : 'material_updated';

        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $action,
            'target_type' => Material::class,
            'target_id' => $material->id,
            'meta' => [
                'title' => $material->title,
                'status' => $material->status,
                'collaborative_edit' => $material->author_id !== $userId,
            ],
        ]);

        return redirect()
            ->route('mentor.materi.index')
            ->with('status', "Materi \"{$material->title}\" berhasil diperbarui.");
    }

    public function toggleHide(Request $request, Material $material): RedirectResponse
    {
        $userId = $request->user()->id;
        $newStatus = $material->status === 'hidden' ? 'published' : 'hidden';

        $material->update([
            'status' => $newStatus,
            'updated_by' => $userId,
        ]);

        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $newStatus === 'hidden' ? 'material_hidden' : 'material_unhidden',
            'target_type' => Material::class,
            'target_id' => $material->id,
            'meta' => ['title' => $material->title, 'status' => $newStatus],
        ]);

        $label = $newStatus === 'hidden' ? 'disembunyikan' : 'ditampilkan kembali';

        return redirect()
            ->route('mentor.materi.index')
            ->with('status', "Materi \"{$material->title}\" berhasil {$label}.");
    }
}
