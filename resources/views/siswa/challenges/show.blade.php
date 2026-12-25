@extends('layouts.app', ['title' => $challenge->title])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <nav class="flex items-center gap-2 text-xs text-zinc-500">
        <a href="{{ route('siswa.dashboard') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100">Dashboard</a>
        <span>/</span>
        <a href="{{ route('siswa.challenges.index') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100">Challenges</a>
        <span>/</span>
        <span class="text-zinc-900 dark:text-zinc-100 font-medium">{{ $challenge->title }}</span>
    </nav>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center rounded-md border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:border-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                    {{ $challenge->category?->name ?? 'Umum' }}
                </span>
                <span class="text-xs text-zinc-400">Author: {{ $challenge->author?->name ?? 'Mentor' }}</span>
                <span class="text-xs text-zinc-400">&bull; {{ $challenge->solves_count }} Solvers</span>
            </div>
            <div class="flex items-center gap-2">
                <span id="solved-badge" class="{{ $userSolve ? 'inline-flex' : 'hidden' }} items-center rounded-md border border-emerald-200 bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800 dark:border-emerald-800 dark:bg-emerald-900 dark:text-emerald-300">
                    ✓ Solved
                </span>
                <div class="px-3 py-1 rounded-lg bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 font-mono font-bold text-sm">
                    {{ $challenge->points }} PTS
                </div>
            </div>
        </div>

        <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900 dark:text-zinc-50">
            {{ $challenge->title }}
        </h1>

        <div class="text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed border-t border-b border-zinc-100 py-4 dark:border-zinc-800 space-y-3 [&_code]:font-mono [&_code]:text-xs [&_code]:bg-zinc-100 [&_code]:dark:bg-zinc-800 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded [&_pre]:rounded-lg [&_pre]:bg-zinc-900 [&_pre]:text-zinc-100 [&_pre]:p-3 [&_pre]:overflow-x-auto">
            {!! $renderedDescription !!}
        </div>

        <p class="text-sm text-zinc-500">Kesulitan: {{ $challenge->difficultyLabel() }}</p>
        @if($challenge->external_url)
            <a href="{{ $challenge->external_url }}" target="_blank" rel="noopener noreferrer" class="underline text-sm">Buka tautan challenge</a>
        @endif
        @if($challenge->attachment_path || $challenge->materials->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                @if($challenge->attachment_path)
                    <a href="{{ route('siswa.challenges.download', $challenge) }}" class="flex items-center gap-3 p-3 rounded-lg border border-zinc-200 bg-zinc-50/60 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950/50 dark:hover:bg-zinc-800 transition-colors">
                        <div class="w-9 h-9 rounded-md bg-zinc-200 dark:bg-zinc-800 flex items-center justify-center text-zinc-600 dark:text-zinc-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-xs text-zinc-900 dark:text-zinc-100">Unduh Lampiran Soal</div>
                            <div class="text-[11px] text-zinc-500 font-mono">{{ basename($challenge->attachment_path) }}</div>
                        </div>
                    </a>
                @endif

                @foreach($challenge->materials as $relatedMaterial)
                    <a href="{{ route('siswa.materi.show', $relatedMaterial) }}" class="flex items-center gap-3 p-3 rounded-lg border border-zinc-200 bg-zinc-50/60 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950/50 dark:hover:bg-zinc-800 transition-colors">
                        <div class="w-9 h-9 rounded-md bg-zinc-200 dark:bg-zinc-800 flex items-center justify-center text-zinc-600 dark:text-zinc-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-xs text-zinc-900 dark:text-zinc-100">Materi Terkait</div>
                            <div class="text-[11px] text-zinc-500 line-clamp-1">{{ $relatedMaterial->title }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div>
            <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-800 dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300 mb-1">
                FR-10 & FR-11: Flag Submission (AJAX)
            </span>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-50">Kirim Flag Jawaban</h2>
            <p class="text-xs text-zinc-500">Format flag bersifat case-sensitive dan exact match (contoh: <code>FLAG{c0d3_fl4g_h3r3}</code>).</p>
        </div>

        <div class="rounded-md border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300 flex items-start gap-2">
            <svg class="w-4 h-4 mt-0.5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                <strong>Perlindungan Brute-force:</strong> Maksimal 10 percobaan per menit. Jika melanggar, sistem akan mengembalikan status 429 Too Many Requests.
            </div>
        </div>

        <div id="flag-feedback" class="{{ $userSolve ? '' : 'hidden' }} rounded-md border p-3 text-xs font-medium {{ $userSolve ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300' : '' }}">
            @if($userSolve)
                Challenge ini sudah Anda selesaikan pada {{ $userSolve->solved_at?->format('d M Y H:i') }} (+{{ $userSolve->points_awarded }} PTS).
            @endif
        </div>

        <form id="flag-form" action="{{ route('siswa.challenges.submit-flag', $challenge) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <div class="flex-1">
                <input type="text" id="flag-input" name="flag" placeholder="FLAG{isi_flag_di_sini}" required
                    {{ $userSolve ? 'disabled' : '' }}
                    class="flex h-10 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 font-mono text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 disabled:cursor-not-allowed disabled:opacity-50 dark:border-zinc-800 dark:placeholder:text-zinc-500">
            </div>
            <button type="submit" id="flag-submit-btn" {{ $userSolve ? 'disabled' : '' }}
                class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                {{ $userSolve ? 'Sudah Solved' : 'Kirim Flag' }}
            </button>
        </form>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <span class="inline-flex items-center rounded-full border border-purple-200 bg-purple-50 px-2 py-0.5 text-[10px] font-semibold text-purple-800 dark:border-purple-900 dark:bg-purple-950/50 dark:text-purple-300 mb-1">
                    FR-13 & BR-03: Solusi Write-up
                </span>
                <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-50">Pengiriman Write-up Siswa</h2>
                <p class="text-xs text-zinc-500">Dokumentasikan langkah penyelesaian Anda untuk direview oleh Mentor.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                Wajib Solved Dahulu
            </span>
        </div>

        <div class="rounded-md border border-zinc-200 bg-zinc-50 p-3 text-xs text-zinc-600 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">
            <strong>Aturan Pengiriman (BR-03):</strong> Write-up hanya dapat dikirim setelah challenge berstatus <strong>Solved</strong>.
        </div>
        @if(session('success')) <p class="text-emerald-600">{{ session('success') }}</p> @endif
        @if($userSolve?->writeup)
            <a class="underline" href="{{ route('siswa.writeups.show', $userSolve->writeup) }}">Lihat write-up dan evaluasi</a>
            <p class="text-sm">Status: {{ ['submitted' => 'Menunggu review', 'accepted' => 'Diterima', 'needs_revision' => 'Perlu Revisi'][$userSolve->writeup->status] }}</p>
            @if($userSolve->writeup->feedback)<p class="whitespace-pre-wrap">{{ $userSolve->writeup->feedback }}</p>@endif
            <button disabled class="opacity-50 border rounded px-4 py-2">Write-up sudah dikirim</button>
        @else
            <form id="writeup-form" method="POST" action="{{ route('siswa.writeups.store', $challenge) }}" class="space-y-3 {{ $userSolve ? '' : 'hidden' }}">
                @csrf
                <label for="writeup-content" class="block font-semibold text-sm">Langkah penyelesaian (pengiriman final)</label>
                <textarea id="writeup-content" name="content" required rows="6" class="w-full rounded-md border border-zinc-200 dark:border-zinc-800 bg-transparent p-3">{{ old('content') }}</textarea>
                @error('content') <p class="text-red-600">{{ $message }}</p> @enderror
                <button type="submit" class="rounded-md bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900 px-4 py-2">Kirim write-up</button>
            </form>
        @endif
    </div>
</div>

@if(!$userSolve)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('flag-form');
    const input = document.getElementById('flag-input');
    const btn = document.getElementById('flag-submit-btn');
    const feedback = document.getElementById('flag-feedback');
    const solvedBadge = document.getElementById('solved-badge');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    let countdownTimer = null;

    function showFeedback(message, type) {
        feedback.classList.remove(
            'hidden',
            'border-emerald-200', 'bg-emerald-50', 'text-emerald-800', 'dark:border-emerald-900', 'dark:bg-emerald-950/40', 'dark:text-emerald-300',
            'border-red-200', 'bg-red-50', 'text-red-800', 'dark:border-red-900', 'dark:bg-red-950/40', 'dark:text-red-300',
            'border-amber-200', 'bg-amber-50', 'text-amber-800', 'dark:border-amber-900', 'dark:bg-amber-950/40', 'dark:text-amber-300'
        );

        if (type === 'success') {
            feedback.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-800', 'dark:border-emerald-900', 'dark:bg-emerald-950/40', 'dark:text-emerald-300');
        } else if (type === 'warning') {
            feedback.classList.add('border-amber-200', 'bg-amber-50', 'text-amber-800', 'dark:border-amber-900', 'dark:bg-amber-950/40', 'dark:text-amber-300');
        } else {
            feedback.classList.add('border-red-200', 'bg-red-50', 'text-red-800', 'dark:border-red-900', 'dark:bg-red-950/40', 'dark:text-red-300');
        }

        feedback.textContent = message;
    }

    function startRateLimitCountdown(seconds) {
        if (countdownTimer) clearInterval(countdownTimer);
        let remaining = Number(seconds) || 60;
        btn.disabled = true;

        const updateText = () => {
            showFeedback(`Terlalu banyak percobaan pengiriman flag. Coba lagi dalam ${remaining} detik.`, 'warning');
        };
        updateText();

        countdownTimer = setInterval(() => {
            remaining -= 1;
            if (remaining <= 0) {
                clearInterval(countdownTimer);
                btn.disabled = false;
                showFeedback('Anda sudah dapat mencoba mengirim flag kembali.', 'warning');
            } else {
                updateText();
            }
        }, 1000);
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const flagValue = input.value;
        if (!flagValue.trim()) return;

        btn.disabled = true;
        btn.textContent = 'Memeriksa...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                },
                body: JSON.stringify({ flag: flagValue }),
            });

            const data = await response.json();

            if (response.status === 429) {
                btn.textContent = 'Kirim Flag';
                startRateLimitCountdown(data.retry_after || 60);
                return;
            }

            if (response.ok && data.success) {
                showFeedback(data.message, 'success');
                solvedBadge.classList.remove('hidden');
                solvedBadge.classList.add('inline-flex');
                document.getElementById('writeup-form')?.classList.remove('hidden');
                input.disabled = true;
                btn.disabled = true;
                btn.textContent = 'Sudah Solved';
                return;
            }

            if (data.status === 'already_solved') {
                showFeedback(data.message, 'warning');
                input.disabled = true;
                btn.disabled = true;
                btn.textContent = 'Sudah Solved';
                return;
            }

            showFeedback(data.message || 'Flag salah.', 'error');
            btn.disabled = false;
            btn.textContent = 'Kirim Flag';
        } catch (err) {
            showFeedback('Terjadi kesalahan jaringan saat mengirim flag.', 'error');
            btn.disabled = false;
            btn.textContent = 'Kirim Flag';
        }
    });
});
</script>
@endif
@endsection
