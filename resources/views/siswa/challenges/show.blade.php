@extends('layouts.app', ['title' => $challenge->title])

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
    <nav aria-label="Lokasi halaman" class="flex flex-wrap items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400"><a href="{{ route('siswa.challenges.index', ['category' => $challenge->category_id]) }}" class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400">← Latihan CTF</a><span aria-hidden="true">/</span><span>{{ $challenge->category?->name ?? 'Umum' }}</span></nav>
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="max-w-3xl"><div class="flex flex-wrap items-center gap-2"><x-challenge-difficulty :challenge="$challenge"/><span id="solved-badge" class="{{ $userSolve ? 'inline-flex' : 'hidden' }} rounded-md bg-emerald-100 px-2 py-1 text-xs font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">✓ Selesai</span></div><h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">{{ $challenge->title }}</h1><p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Dibuat oleh {{ $challenge->author?->name ?? 'Mentor' }}</p></div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 dark:border-emerald-900 dark:bg-emerald-950"><p id="challenge-points-label" class="text-xs font-medium text-emerald-700 dark:text-emerald-300">{{ $userSolve ? 'Poin diperoleh' : 'Poin jika benar' }}</p><p id="challenge-points-value" class="mt-1 font-mono text-2xl font-bold text-emerald-800 dark:text-emerald-300">{{ $userSolve?->points_awarded ?? $challenge->points }} PTS</p></div>
    </div>

    @if(session('success'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">{{ session('success') }} <a href="#writeup" class="underline">Lihat status write-up</a></div>@endif

    <nav aria-label="Langkah challenge" class="grid grid-cols-3 gap-1.5 rounded-xl border border-zinc-200 bg-white p-2 dark:border-zinc-800 dark:bg-zinc-900 sm:gap-3">
        <a href="#soal" class="rounded-lg px-2 py-2.5 text-center text-xs font-semibold hover:bg-zinc-100 dark:hover:bg-zinc-800 sm:text-sm"><span class="font-mono text-emerald-700 dark:text-emerald-400">01</span> Baca soal</a>
        <a href="#submit-flag" class="rounded-lg bg-emerald-50 px-2 py-2.5 text-center text-xs font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 sm:text-sm"><span class="font-mono">02</span> Kirim flag</a>
        <a href="#writeup" class="rounded-lg px-2 py-2.5 text-center text-xs font-semibold hover:bg-zinc-100 dark:hover:bg-zinc-800 sm:text-sm"><span class="font-mono text-emerald-700 dark:text-emerald-400">03</span> Tulis write-up</a>
    </nav>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        <section id="soal" class="min-w-0 scroll-mt-36 space-y-4 lg:scroll-mt-24">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 sm:p-7 dark:border-zinc-800 dark:bg-zinc-900">
                <h2 class="text-lg font-bold">Petunjuk challenge</h2>
                <div class="mt-4 space-y-4 wrap-break-word text-[15px] leading-7 text-zinc-700 dark:text-zinc-300 [&_h2]:text-xl [&_h2]:font-bold [&_h3]:text-lg [&_h3]:font-semibold [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_a]:text-emerald-700 [&_a]:underline [&_a]:dark:text-emerald-400 [&_code]:font-mono [&_code]:text-xs [&_code]:bg-zinc-100 [&_code]:dark:bg-zinc-800 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded [&_pre]:rounded-lg [&_pre]:bg-zinc-900 [&_pre]:text-zinc-100 [&_pre]:p-4 [&_pre]:overflow-x-auto [&_pre_code]:bg-transparent [&_pre_code]:p-0 [&_img]:max-w-full">{!! $renderedDescription !!}</div>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                <h2 class="font-bold">Sumber untuk mengerjakan</h2>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Gunakan lampiran atau tautan latihan jika tersedia. Jika bingung, pelajari materi terkait.</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @if($challenge->attachment_path)
                        <a href="{{ route('siswa.challenges.download', $challenge) }}" class="rounded-lg border border-zinc-200 p-4 hover:border-emerald-500 dark:border-zinc-700"><span class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400">Lampiran soal</span><span class="mt-1 block font-semibold text-emerald-700 dark:text-emerald-400">Unduh lampiran ↓</span><span class="mt-1 block break-all text-xs text-zinc-500 dark:text-zinc-400">{{ basename($challenge->attachment_path) }}</span></a>
                    @endif
                    @if($challenge->external_url)
                        <a href="{{ $challenge->external_url }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-zinc-200 p-4 hover:border-emerald-500 dark:border-zinc-700"><span class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400">Tautan eksternal</span><span class="mt-1 block font-semibold text-emerald-700 dark:text-emerald-400">Buka tautan latihan ↗</span></a>
                    @endif
                    @foreach($challenge->materials as $material)
                        <a href="{{ route('siswa.materi.show', $material) }}" class="rounded-lg border border-emerald-200 bg-emerald-50/50 p-4 hover:bg-emerald-50 dark:border-emerald-900 dark:bg-emerald-950/40"><span class="block text-xs font-semibold text-emerald-700 dark:text-emerald-400">Materi panduan</span><span class="mt-1 block text-sm font-semibold">{{ $material->title }} →</span></a>
                    @endforeach
                    @if($challenge->materials->isEmpty())
                        <a href="{{ route('siswa.materi.index', ['category' => $challenge->category_id]) }}" class="rounded-lg border border-zinc-200 p-4 hover:border-emerald-500 dark:border-zinc-700"><span class="block text-xs text-zinc-500 dark:text-zinc-400">Perlu penjelasan?</span><span class="mt-1 block text-sm font-semibold text-emerald-700 dark:text-emerald-400">Cari materi topik ini →</span></a>
                    @endif
                </div>
            </div>
        </section>
        <aside id="submit-flag" class="scroll-mt-36 rounded-xl border border-emerald-200 bg-white p-5 dark:border-emerald-900 dark:bg-zinc-900 lg:sticky lg:top-24 lg:scroll-mt-24">
            <h2 class="text-lg font-bold">Kirim flag jawaban</h2>
            <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Cari kode rahasia sesuai petunjuk soal. Masukkan flag lengkap, termasuk format dan huruf besar/kecil.</p>
            <div id="flag-feedback" role="status" aria-live="polite" tabindex="-1" class="{{ $userSolve ? '' : 'hidden' }} mt-4 rounded-lg border p-3 text-sm font-medium {{ $userSolve ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300' : '' }}">
                @if($userSolve)Challenge sudah selesai. Kamu memperoleh +{{ $userSolve->points_awarded }} poin.@endif
            </div>
            <form id="flag-form" action="{{ route('siswa.challenges.submit-flag', $challenge) }}" method="POST" class="{{ $userSolve ? 'hidden' : '' }} mt-5 space-y-3">
                @csrf
                <label for="flag-input" class="block text-sm font-semibold">Flag jawaban</label>
                <input type="text" id="flag-input" name="flag" placeholder="FLAG{...}" required maxlength="500" autocomplete="off" spellcheck="false" autocapitalize="off" {{ $userSolve ? 'disabled' : '' }} class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 px-3 py-3 font-mono text-sm focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-700 dark:bg-zinc-950">
                <button type="submit" id="flag-submit-btn" {{ $userSolve ? 'disabled' : '' }} class="w-full rounded-lg bg-emerald-700 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-emerald-400 dark:text-emerald-950">Kirim flag</button>
                <p class="text-xs leading-relaxed text-zinc-500 dark:text-zinc-400">Maksimal 10 percobaan per menit. Jawaban benar hanya memberikan poin satu kali.</p>
            </form>
            <div id="next-after-solve" class="{{ $userSolve ? '' : 'hidden' }} mt-4 space-y-3">
                <a href="#writeup" class="block rounded-lg bg-emerald-700 px-3 py-3 text-center text-sm font-semibold text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950">{{ $userSolve?->writeup ? 'Lihat status write-up' : 'Lanjut tulis write-up' }} ↓</a>
                <a href="{{ route('siswa.challenges.index', ['status' => 'unsolved']) }}" class="block rounded-lg border border-zinc-200 px-3 py-2.5 text-center text-sm font-semibold hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">Coba challenge lain →</a>
            </div>
        </aside>
    </div>

    <section id="writeup" class="scroll-mt-36 rounded-xl border border-zinc-200 bg-white p-5 sm:p-7 dark:border-zinc-800 dark:bg-zinc-900 lg:scroll-mt-24">
        <div class="flex flex-wrap items-start justify-between gap-3"><div><h2 class="text-xl font-bold">Write-up solusi</h2><p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Write-up adalah penjelasan tentang bagaimana kamu menemukan flag. Mentor akan membaca dan memberi umpan balik.</p></div><a href="{{ route('siswa.writeups.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Write-up saya →</a></div>
        @if($userSolve?->writeup)
            <div class="mt-5 rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <p class="font-semibold">Write-up sudah dikirim</p><p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Status: {{ ['submitted' => 'Menunggu review', 'accepted' => 'Diterima', 'needs_revision' => 'Perlu revisi'][$userSolve->writeup->status] }}</p>
                @if($userSolve->writeup->feedback)<p class="mt-3 text-sm whitespace-pre-wrap wrap-break-word">{{ $userSolve->writeup->feedback }}</p>@endif
                <a class="mt-4 inline-flex rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white dark:bg-emerald-400 dark:text-emerald-950" href="{{ route('siswa.writeups.show', $userSolve->writeup) }}">Lihat write-up dan evaluasi →</a>
            </div>
        @else
            <div id="writeup-locked" class="{{ $userSolve ? 'hidden' : '' }} mt-5 rounded-lg bg-zinc-50 p-4 text-sm text-zinc-600 dark:bg-zinc-950 dark:text-zinc-400"><p class="font-semibold">Selesaikan challenge terlebih dahulu.</p><p class="mt-1">Form penulisan akan terbuka setelah flag dinyatakan benar.</p><a href="#submit-flag" class="mt-2 inline-block font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Kembali ke pengiriman flag ↑</a></div>
            <form id="writeup-form" action="{{ route('siswa.writeups.store', $challenge) }}" method="POST" class="{{ $userSolve ? '' : 'hidden' }} mt-5 max-w-3xl space-y-4">
                @csrf
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-200">Sebelum mengirim, pastikan penjelasan sudah lengkap. Write-up hanya dapat dikirim satu kali dan tidak dapat diedit setelah dikirim.</div>
                <label for="writeup-content" class="block text-sm font-semibold">Langkah penyelesaian</label>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Ceritakan konsep yang digunakan, langkah pengerjaan, dan bagaimana flag ditemukan.</p>
                <textarea id="writeup-content" name="content" required maxlength="50000" rows="8" placeholder="1. Konsep yang saya gunakan...&#10;2. Langkah pengerjaan...&#10;3. Cara menemukan flag..." class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-4 text-sm leading-relaxed focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-700 dark:bg-zinc-950">{{ old('content') }}</textarea>
                @error('content')<p role="alert" class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950">Kirim write-up</button>
            </form>
        @endif
    </section>
</div>

@if(!$userSolve)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('flag-form');
    const input = document.getElementById('flag-input');
    const button = document.getElementById('flag-submit-btn');
    const feedback = document.getElementById('flag-feedback');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const toneClasses = {
        success: 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300',
        warning: 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-300',
        error: 'border-red-200 bg-red-50 text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-300',
    };

    function showFeedback(message, tone) {
        feedback.className = `mt-4 rounded-lg border p-3 text-sm font-medium ${toneClasses[tone]}`;
        feedback.textContent = message;
    }

    function startCountdown(seconds) {
        const deadline = Date.now() + Math.max(1, Number(seconds) || 60) * 1000;
        button.disabled = true;
        const update = () => {
            const remaining = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
            button.textContent = remaining ? `Coba lagi (${remaining}s)` : 'Kirim flag';
            if (!remaining) {
                clearInterval(timer);
                button.disabled = false;
                showFeedback('Kamu sudah bisa mencoba mengirim flag kembali.', 'warning');
            }
        };
        const timer = setInterval(update, 1000);
        update();
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!input.value.trim() || button.disabled) return;
        button.disabled = true;
        button.textContent = 'Memeriksa...';
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken || ''},
                body: JSON.stringify({flag: input.value}),
            });
            if (response.status === 401 || response.status === 419) {
                showFeedback('Sesi login berakhir. Muat ulang halaman dan masuk kembali.', 'warning');
                button.textContent = 'Muat ulang halaman';
                button.disabled = false;
                button.type = 'button';
                button.onclick = () => location.reload();
                return;
            }
            const data = await response.json();
            if (response.status === 429) {
                showFeedback(data.message || 'Terlalu banyak percobaan. Tunggu sebelum mencoba kembali.', 'warning');
                startCountdown(data.retry_after);
                return;
            }
            if (response.ok && data.success) {
                showFeedback(`Flag benar! +${data.points_awarded} poin. Kamu sekarang dapat menulis write-up.`, 'success');
                form.classList.add('hidden');
                document.getElementById('solved-badge').classList.remove('hidden');
                document.getElementById('solved-badge').classList.add('inline-flex');
                document.getElementById('next-after-solve').classList.remove('hidden');
                document.getElementById('writeup-locked')?.classList.add('hidden');
                document.getElementById('writeup-form')?.classList.remove('hidden');
                document.getElementById('challenge-points-label').textContent = 'Poin diperoleh';
                document.getElementById('challenge-points-value').textContent = data.points_awarded + ' PTS';
                const points = document.getElementById('student-nav-points');
                if (points && Number.isFinite(data.total_points)) points.textContent = new Intl.NumberFormat('id-ID').format(data.total_points);
                feedback.focus({preventScroll: true});
                return;
            }
            if (data.status === 'already_solved') {
                location.reload();
                return;
            }
            showFeedback(data.message || 'Flag belum tepat. Periksa kembali jawabanmu.', 'error');
        } catch (error) {
            showFeedback('Koneksi terputus. Pastikan internet aktif dan coba kembali.', 'error');
        }
        button.disabled = false;
        button.textContent = 'Kirim flag';
    });
});
</script>
@endif
@endsection
