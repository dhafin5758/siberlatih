<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\StoreChallengeRequest;
use App\Http\Requests\Mentor\UpdateChallengeRequest;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ChallengeController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLogs) {}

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
        $actor = $request->user();
        $attachmentPath = $this->storeAttachment($request);

        try {
            $challenge = DB::transaction(function () use ($data, $actor, $attachmentPath): Challenge {
                $challenge = Challenge::query()->create([
                    'category_id' => $data['category_id'],
                    'author_id' => $actor->id,
                    'updated_by' => $actor->id,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'points' => $data['points'],
                    'difficulty' => $data['difficulty'] ?? null,
                    'external_url' => $data['external_url'] ?? null,
                    'flag_encrypted' => $data['flag'],
                    'attachment_path' => $attachmentPath,
                    'status' => $data['status'],
                ]);

                if (! empty($data['material_ids'])) {
                    $challenge->materials()->sync($data['material_ids']);
                }

                $action = $challenge->status === 'published' ? 'challenge_published' : 'challenge_created';
                $this->activityLogs->log($actor, $action, $challenge, [
                    'title' => $challenge->title,
                    'status' => $challenge->status,
                    'points' => $challenge->points,
                ]);

                return $challenge;
            });
        } catch (Throwable $exception) {
            if ($attachmentPath !== null) {
                Storage::disk('local')->delete($attachmentPath);
            }

            throw $exception;
        }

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
        $actor = $request->user();

        $payload = [
            'category_id' => $data['category_id'],
            'updated_by' => $actor->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'points' => $data['points'],
            'difficulty' => $data['difficulty'] ?? $challenge->difficulty,
            'external_url' => $data['external_url'] ?? null,
            'status' => $data['status'],
        ];

        if (! empty($data['flag'])) {
            $payload['flag_encrypted'] = $data['flag'];
        }

        $attachmentPath = $this->storeAttachment($request);
        if ($attachmentPath !== null) {
            $payload['attachment_path'] = $attachmentPath;
        }

        try {
            $oldAttachmentPath = DB::transaction(function () use ($challenge, $payload, $data, $actor): ?string {
                $lockedChallenge = Challenge::query()->lockForUpdate()->findOrFail($challenge->getKey());
                $previousStatus = $lockedChallenge->status;
                $oldAttachmentPath = $lockedChallenge->attachment_path;
                $lockedChallenge->update($payload);
                $lockedChallenge->materials()->sync($data['material_ids'] ?? []);

                $action = $previousStatus !== 'published' && $lockedChallenge->status === 'published'
                    ? 'challenge_published'
                    : 'challenge_updated';

                $this->activityLogs->log($actor, $action, $lockedChallenge, [
                    'title' => $lockedChallenge->title,
                    'previous_status' => $previousStatus,
                    'status' => $lockedChallenge->status,
                    'collaborative_edit' => $lockedChallenge->author_id !== $actor->id,
                ]);

                return $oldAttachmentPath;
            });
        } catch (Throwable $exception) {
            if ($attachmentPath !== null) {
                Storage::disk('local')->delete($attachmentPath);
            }

            throw $exception;
        }

        if ($attachmentPath !== null && $oldAttachmentPath !== null) {
            Storage::disk(str_starts_with($oldAttachmentPath, 'challenge-attachments/') ? 'local' : 'public')->delete($oldAttachmentPath);
        }

        return redirect()
            ->route('mentor.challenges.index')
            ->with('status', "Challenge \"{$data['title']}\" berhasil diperbarui.");
    }

    public function toggleHide(Request $request, Challenge $challenge): RedirectResponse
    {
        $actor = $request->user();

        $challenge = DB::transaction(function () use ($challenge, $actor): Challenge {
            $challenge = Challenge::query()->lockForUpdate()->findOrFail($challenge->getKey());
            $previousStatus = $challenge->status;
            $newStatus = $previousStatus === 'hidden' ? 'published' : 'hidden';
            $challenge->update(['status' => $newStatus, 'updated_by' => $actor->id]);

            $action = $newStatus === 'hidden' ? 'challenge_hidden' : 'challenge_unhidden';
            $this->activityLogs->log($actor, $action, $challenge, [
                'title' => $challenge->title,
                'previous_status' => $previousStatus,
                'status' => $newStatus,
            ]);

            return $challenge;
        });

        $label = $challenge->status === 'hidden' ? 'disembunyikan' : 'ditampilkan kembali';

        return redirect()
            ->route('mentor.challenges.index')
            ->with('status', "Challenge \"{$challenge->title}\" berhasil {$label}.");
    }

    public function close(Request $request, Challenge $challenge): RedirectResponse
    {
        $actor = $request->user();

        DB::transaction(function () use ($challenge, $actor): void {
            $challenge = Challenge::query()->lockForUpdate()->findOrFail($challenge->getKey());
            if ($challenge->status !== 'closed') {
                $challenge->update(['status' => 'closed', 'updated_by' => $actor->id]);
                $this->activityLogs->log($actor, 'challenge_closed', $challenge, ['title' => $challenge->title]);
            }
        });

        return redirect()
            ->route('mentor.challenges.index')
            ->with('status', "Challenge \"{$challenge->title}\" berhasil ditutup.");
    }

    private function storeAttachment(Request $request): ?string
    {
        $attachment = $request->file('attachment');
        if ($attachment === null) {
            return null;
        }

        $path = $attachment->store('challenge-attachments', 'local');
        if ($path === false) {
            throw ValidationException::withMessages(['attachment' => 'Lampiran tidak dapat disimpan.']);
        }

        return $path;
    }
}
