@extends('layouts.app', ['title' => 'Write-up Saya'])

@section('content')
<div class="mx-auto max-w-5xl space-y-6 px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-3"><div><h1 class="text-3xl font-extrabold tracking-tight">Write-up saya</h1><p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">Tuliskan cara kamu menyelesaikan challenge dan baca evaluasi dari mentor.</p></div><a href="{{ route('siswa.challenges.index', ['status' => 'unsolved']) }}" class="rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold hover:border-emerald-500 dark:border-zinc-800 dark:bg-zinc-900">Cari challenge →</a></div>
    <div class="grid grid-cols-3 gap-3">
        @foreach(['todo' => 'Belum ditulis', 'submitted' => 'Menunggu review', 'reviewed' => 'Sudah dievaluasi'] as $key => $label)
            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900"><p class="text-xs leading-snug text-zinc-500 dark:text-zinc-400">{{ $label }}</p><p class="mt-2 text-2xl font-extrabold {{ $key === 'todo' ? 'text-amber-700 dark:text-amber-300' : ($key === 'reviewed' ? 'text-emerald-700 dark:text-emerald-400' : '') }}">{{ $groups->get($key, collect())->count() }}</p></div>
        @endforeach
    </div>
    @if($solves->isEmpty())
        <section class="rounded-xl border border-dashed border-zinc-300 bg-white p-8 text-center dark:border-zinc-700 dark:bg-zinc-900"><h2 class="text-lg font-bold">Belum ada challenge yang selesai</h2><p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Temukan flag pada challenge pertama agar kamu bisa mulai menulis write-up.</p><a href="{{ route('siswa.challenges.index', ['difficulty' => 'easy', 'status' => 'unsolved']) }}" class="mt-4 inline-flex rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white dark:bg-emerald-400 dark:text-emerald-950">Mulai latihan Easy →</a></section>
    @endif
    @foreach(['todo' => 'Belum ditulis', 'submitted' => 'Menunggu review mentor', 'reviewed' => 'Hasil evaluasi', 'unavailable' => 'Challenge tidak aktif'] as $key => $label)
        @if($groups->has($key))
            <section class="space-y-3"><h2 class="text-lg font-bold">{{ $label }}</h2>
                <div class="divide-y divide-zinc-100 overflow-hidden rounded-xl border border-zinc-200 bg-white dark:divide-zinc-800 dark:border-zinc-800 dark:bg-zinc-900">
                    @foreach($groups->get($key) as $solve)
                        <article class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                            <div class="min-w-0"><span class="text-xs text-zinc-500 dark:text-zinc-400">{{ $solve->challenge->category?->name ?? 'Umum' }} · {{ $solve->solved_at?->format('d M Y') }} · +{{ $solve->points_awarded }} PTS</span><h3 class="mt-1 text-sm font-bold sm:text-base">{{ $solve->challenge->title }}</h3>
                                @if($solve->writeup)
                                    <p class="mt-1 text-xs font-semibold {{ $solve->writeup->status === 'accepted' ? 'text-emerald-700 dark:text-emerald-400' : ($solve->writeup->status === 'needs_revision' ? 'text-amber-700 dark:text-amber-300' : 'text-zinc-500 dark:text-zinc-400') }}">{{ ['accepted' => 'Diterima', 'needs_revision' => 'Perlu revisi', 'submitted' => 'Menunggu review'][$solve->writeup->status] }}</p>
                                @elseif($key === 'unavailable')<p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Write-up tidak dapat dikirim karena challenge sudah tidak aktif.</p>@endif
                            </div>
                            @if($solve->writeup)<a href="{{ route('siswa.writeups.show', $solve->writeup) }}" class="shrink-0 rounded-lg border border-zinc-200 px-4 py-2.5 text-center text-sm font-semibold hover:border-emerald-500 dark:border-zinc-700">{{ $key === 'reviewed' ? 'Baca umpan balik' : 'Lihat write-up' }} →</a>
                            @elseif($key === 'todo')<a href="{{ route('siswa.challenges.show', $solve->challenge) }}#writeup" class="shrink-0 rounded-lg bg-emerald-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950">Tulis write-up →</a>@endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
</div>
@endsection
