<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Challenge;
use App\Models\Writeup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WriteupController extends Controller
{
    public function show(Writeup $writeup): View
    {
        Gate::authorize('view', $writeup);

        return view('siswa.writeup', ['writeup' => $writeup->load('solve.challenge', 'reviewer')]);
    }

    public function store(Request $request, Challenge $challenge): RedirectResponse
    {
        abort_unless($challenge->status === 'published', 403);

        DB::transaction(function () use ($request, $challenge): void {
            $solve = $request->user()->solves()->where('challenge_id', $challenge->id)->lockForUpdate()->first();
            abort_unless($solve, 403);
            Gate::authorize('submit', [Writeup::class, $solve]);

            $validated = $request->validate(['content' => ['required', 'string', 'max:50000']]);
            $solve->writeup()->create(['content' => $validated['content'], 'status' => 'submitted']);
        });

        return redirect()->route('siswa.challenges.show', $challenge)->with('success', 'Write-up berhasil dikirim.');
    }
}
