<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\StoreChallengeRequest;
use App\Http\Requests\Mentor\UpdateChallengeRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ChallengeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Challenge::query()
            ->with(['category', 'author', 'editor', 'materials'])
            ->withCount('solves')
            ->latest('updated_at');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('mentor.challenges.index', [
            'challenges' => $query->get(),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('mentor.challenges.create', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'materials' => Material::query()->where('status', '!=', 'hidden')->orderBy('title')->get(),
        ]);
    }

    public function store(StoreChallengeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $userId = $request->user()->id;

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('challenges', 'public');
        }

        $challenge = Challenge::query()->create([
            'category_id' => $data['category_id'],
            'author_id' => $userId,
            'updated_by' => $userId,
            'title' => $data['title'],
            'description' => $data['description'],
            'points' => $data['points'],
            'flag_encrypted' => $data['flag'],
            'attachment_path' => $attachmentPath,
            'status' => $data['status'],
        ]);

        if (! empty($data['material_ids'])) {
            $challenge->materials()->sync($data['material_ids']);
        }

        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $challenge->status === 'published' ? 'challenge_published' : 'challenge_created',
            'target_type' => Challenge::class,
            'target_id' => $challenge->id,
            'meta' => ['title' => $challenge->title, 'status' => $challenge->status, 'points' => $challenge->points],
        ]);

        return redirect()
            ->route('mentor.challenges.index')
            ->with('status', "Challenge \"{$challenge->title}\" berhasil dibuat.");
    }

    public function edit(Challenge $challenge): View
    {
        return view('mentor.challenges.edit', [
            'challenge' => $challenge->load(['category', 'author', 'editor', 'materials']),
            'categories' => Category::query()->orderBy('name')->get(),
            'materials' => Material::query()->where('status', '!=', 'hidden')->orderBy('title')->get(),
        ]);
    }

    public function update(UpdateChallengeRequest $request, Challenge $challenge): RedirectResponse
    {
        $data = $request->validated();
        $userId = $request->user()->id;
        $previousStatus = $challenge->status;

        $payload = [
            'category_id' => $data['category_id'],
            'updated_by' => $userId,
            'title' => $data['title'],
            'description' => $data['description'],
            'points' => $data['points'],
            'status' => $data['status'],
        ];

        if (! empty($data['flag'])) {
            $payload['flag_encrypted'] = $data['flag'];
        }

        if ($request->hasFile('attachment')) {
            if ($challenge->attachment_path && Storage::disk('public')->exists($challenge->attachment_path)) {
                Storage::disk('public')->delete($challenge->attachment_path);
            }
            $payload['attachment_path'] = $request->file('attachment')->store('challenges', 'public');
        }

        // BR-05: Kolaborasi mentor tidak pernah mengubah author_id
        $challenge->update($payload);
        $challenge->materials()->sync($data['material_ids'] ?? []);

        $action = $previousStatus !== 'published' && $challenge->status === 'published'
            ? 'challenge_published'
            : 'challenge_updated';

        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $action,
            'target_type' => Challenge::class,
            'target_id' => $challenge->id,
            'meta' => [
                'title' => $challenge->title,
                'status' => $challenge->status,
                'collaborative_edit' => $challenge->author_id !== $userId,
            ],
        ]);

        return redirect()
            ->route('mentor.challenges.index')
            ->with('status', "Challenge \"{$challenge->title}\" berhasil diperbarui.");
    }

    public function toggleHide(Request $request, Challenge $challenge): RedirectResponse
    {
        $userId = $request->user()->id;
        $newStatus = $challenge->status === 'hidden' ? 'published' : 'hidden';

        $challenge->update([
            'status' => $newStatus,
            'updated_by' => $userId,
        ]);

        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $newStatus === 'hidden' ? 'challenge_hidden' : 'challenge_unhidden',
            'target_type' => Challenge::class,
            'target_id' => $challenge->id,
            'meta' => ['title' => $challenge->title, 'status' => $newStatus],
        ]);

        $label = $newStatus === 'hidden' ? 'disembunyikan' : 'ditampilkan kembali';

        return redirect()
            ->route('mentor.challenges.index')
            ->with('status', "Challenge \"{$challenge->title}\" berhasil {$label}.");
    }

    public function close(Request $request, Challenge $challenge): RedirectResponse
    {
        $userId = $request->user()->id;

        $challenge->update([
            'status' => 'closed',
            'updated_by' => $userId,
        ]);

        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => 'challenge_closed',
            'target_type' => Challenge::class,
            'target_id' => $challenge->id,
            'meta' => ['title' => $challenge->title],
        ]);

        return redirect()
            ->route('mentor.challenges.index')
            ->with('status', "Challenge \"{$challenge->title}\" berhasil ditutup.");
    }
}
