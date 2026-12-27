@extends('layouts.app', ['title' => 'Latihan CTF'])

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight">Latihan CTF</h1>
            <p class="mt-2 max-w-2xl text-sm text-zinc-600 dark:text-zinc-400">Pilih challenge, temukan kode rahasia (flag), dan kirim jawaban untuk mendapatkan poin.</p>
        </div>
        <a href="{{ route('siswa.materi.index', $selectedCategory ? ['category' => $selectedCategory] : []) }}" class="rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold hover:border-emerald-500 dark:border-zinc-800 dark:bg-zinc-900">Butuh materi? →</a>
    </div>
    <div class="flex flex-col justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 sm:flex-row sm:items-center dark:border-emerald-900 dark:bg-emerald-950/50">
        <div><h2 class="text-sm font-bold text-emerald-900 dark:text-emerald-300">Baru mulai CTF?</h2><p class="mt-1 text-sm text-emerald-800 dark:text-emerald-200">Coba challenge Easy terlebih dahulu. Kamu bisa membuka materi terkait pada setiap soal.</p></div>
        <a href="{{ route('siswa.challenges.index', ['difficulty' => 'easy', 'status' => 'unsolved']) }}" class="shrink-0 rounded-lg bg-emerald-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950">Pilih latihan pemula</a>
    </div>

    <form method="GET" action="{{ route('siswa.challenges.index') }}" class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-end">
            <label class="block text-xs font-semibold">Cari challenge
                <input type="search" name="search" value="{{ $search }}" placeholder="Judul challenge" class="mt-1 block w-full rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2.5 text-sm font-normal focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-700 dark:bg-zinc-950">
            </label>
            <label class="block text-xs font-semibold">Topik
                <select name="category" class="mt-1 block w-full rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2.5 text-sm font-normal focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-700 dark:bg-zinc-950">
                    <option value="0">Semua topik</option>
                    @foreach($categories as $category)<option value="{{ $category->id }}" @selected($selectedCategory === $category->id)>{{ $category->name }}</option>@endforeach
                </select>
            </label>
            <label class="block text-xs font-semibold">Kesulitan
                <select name="difficulty" class="mt-1 block w-full rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2.5 text-sm font-normal focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-700 dark:bg-zinc-950">
                    @foreach(['all' => 'Semua level', 'easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $value => $label)<option value="{{ $value }}" @selected($difficultyFilter === $value)>{{ $label }}</option>@endforeach
                </select>
            </label>
            <label class="block text-xs font-semibold">Status
                <select name="status" class="mt-1 block w-full rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2.5 text-sm font-normal focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-700 dark:bg-zinc-950">
                    @foreach(['all' => 'Semua status', 'unsolved' => 'Belum selesai', 'solved' => 'Selesai'] as $value => $label)<option value="{{ $value }}" @selected($statusFilter === $value)>{{ $label }}</option>@endforeach
                </select>
            </label>
            <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-900">Terapkan</button>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-zinc-500 dark:text-zinc-400"><span>Menampilkan {{ $challenges->count() }} dari {{ $totalPublished }} challenge aktif · urutan termudah dulu</span><a href="{{ route('siswa.challenges.index') }}" class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Reset filter</a></div>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($challenges as $challenge)
            @php($solve = $solves->get($challenge->id))
            <article @class(['flex flex-col rounded-xl border bg-white p-5 dark:bg-zinc-900', 'border-emerald-300 dark:border-emerald-900' => $solve, 'border-zinc-200 dark:border-zinc-800' => !$solve])>
                <div class="flex flex-wrap items-center justify-between gap-2"><span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">{{ $challenge->category?->name ?? 'Umum' }}</span><x-challenge-difficulty :challenge="$challenge"/></div>
                <h2 class="mt-3 text-lg font-bold leading-snug"><a href="{{ route('siswa.challenges.show', $challenge) }}" class="hover:text-emerald-700 dark:hover:text-emerald-400">{{ $challenge->title }}</a></h2>
                <p class="mt-2 flex-1 text-sm leading-relaxed text-zinc-600 line-clamp-3 dark:text-zinc-400">{{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($challenge->description, ['html_input' => 'strip', 'allow_unsafe_links' => false])), 145) }}</p>
                <div class="mt-4 flex flex-wrap gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                    @if($challenge->materials_count)<span class="rounded-md bg-zinc-100 px-2 py-1 dark:bg-zinc-800">{{ $challenge->materials_count }} materi terkait</span>@endif
                    @if($challenge->attachment_path)<span class="rounded-md bg-zinc-100 px-2 py-1 dark:bg-zinc-800">Lampiran</span>@endif
                    @if($challenge->external_url)<span class="rounded-md bg-zinc-100 px-2 py-1 dark:bg-zinc-800">Tautan latihan</span>@endif
                </div>
                <div class="mt-4 flex items-center justify-between gap-2 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                    <div><p class="font-mono text-lg font-bold {{ $solve ? 'text-emerald-700 dark:text-emerald-400' : '' }}">{{ $solve ? '+' . $solve->points_awarded : $challenge->points }} PTS</p><p class="text-xs {{ $solve ? 'font-semibold text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400' }}">{{ $solve ? '✓ Selesai' : 'Belum selesai' }}</p></div>
                    <a href="{{ route('siswa.challenges.show', $challenge) }}" @class(['rounded-lg px-4 py-2.5 text-sm font-semibold', 'border border-emerald-200 text-emerald-800 hover:bg-emerald-50 dark:border-emerald-900 dark:text-emerald-300 dark:hover:bg-emerald-950' => $solve, 'bg-emerald-700 text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950' => !$solve])>{{ $solve ? 'Lihat hasil' : 'Kerjakan' }} →</a>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-zinc-300 bg-white p-8 text-center dark:border-zinc-700 dark:bg-zinc-900 sm:col-span-2 lg:col-span-3"><h2 class="font-bold">Tidak ada challenge yang sesuai</h2><p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Coba topik, tingkat kesulitan, atau status lain.</p><a href="{{ route('siswa.challenges.index') }}" class="mt-4 inline-flex rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">Tampilkan semua challenge</a></div>
        @endforelse
    </div>
</div>
@endsection
