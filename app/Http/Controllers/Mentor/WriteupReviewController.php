<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Writeup;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WriteupReviewController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLogs) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Writeup::class);
        $status = $request->query('status', 'all');
        $writeups = Writeup::query()
            ->with(['solve.user.studentProfile', 'solve.challenge'])
            ->when(in_array($status, ['submitted', 'accepted', 'needs_revision'], true), fn ($query) => $query->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('mentor.writeups.index', compact('writeups', 'status'));
    }

    public function show(Writeup $writeup): View
    {
        Gate::authorize('view', $writeup);

        return view('mentor.writeups.show', ['writeup' => $writeup->load('solve.user.studentProfile', 'solve.challenge', 'reviewer')]);
    }

    public function update(Request $request, Writeup $writeup): RedirectResponse
    {
        Gate::authorize('review', $writeup);
        $validated = $request->validate([
            'status' => ['required', 'in:accepted,needs_revision'],
            'feedback' => ['required', 'string', 'max:10000'],
        ]);

        DB::transaction(function () use ($request, $writeup, $validated): void {
            $lockedWriteup = Writeup::query()->lockForUpdate()->findOrFail($writeup->getKey());
            Gate::authorize('review', $lockedWriteup);
            $lockedWriteup->update([...$validated, 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
            $this->activityLogs->log($request->user(), 'writeup_reviewed', $lockedWriteup, ['status' => $validated['status'], 'title' => $lockedWriteup->solve->challenge->title]);
        });

        return redirect()->route('mentor.writeups.show', $writeup)->with('success', 'Evaluasi berhasil disimpan.');
    }
}
