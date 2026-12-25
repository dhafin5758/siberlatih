@extends('layouts.app', ['title' => 'Katalog CTF Challenge'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-09: Katalog Soal CTF</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Daftar Challenge Aktif</h1>
            <p class="text-sm text-zinc-500">Pilih soal berdasarkan kategori, temukan flag tersembunyi, dan kumpulkan poin.</p>
        </div>
        <form method="GET" action="{{ route('siswa.challenges.index') }}" class="flex flex-wrap items-center gap-3">
            @if($selectedCategory > 0)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama challenge..."
                class="flex h-9 w-60 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:placeholder:text-zinc-500">
            <select name="status" onchange="this.form.submit()" class="flex h-9 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="unsolved" {{ $statusFilter === 'unsolved' ? 'selected' : '' }}>Belum Selesai</option>
                <option value="solved" {{ $statusFilter === 'solved' ? 'selected' : '' }}>Sudah Solved</option>
            </select>
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 h-9 text-xs font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                Filter
            </button>
        </form>
    </div>

    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        <a href="{{ route('siswa.challenges.index', array_filter(['status' => $statusFilter !== 'all' ? $statusFilter : null, 'search' => $search])) }}"
           class="px-3 py-1.5 rounded-full transition-colors {{ $selectedCategory === 0 ? 'font-semibold bg-zinc-900 text-white dark:bg-zinc-50 dark:text-zinc-900' : 'font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300' }}">
            Semua ({{ $totalPublished }})
        </a>
        @foreach($categories as $category)
            <a href="{{ route('siswa.challenges.index', array_filter(['category' => $category->id, 'status' => $statusFilter !== 'all' ? $statusFilter : null, 'search' => $search])) }}"
               class="px-3 py-1.5 rounded-full transition-colors {{ $selectedCategory === $category->id ? 'font-semibold bg-zinc-900 text-white dark:bg-zinc-50 dark:text-zinc-900' : 'font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300' }}">
                {{ $category->name }} ({{ $category->challenges_count }})
            </a>
        @endforeach
    </div>

    @if($challenges->isEmpty())
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white p-10 text-center dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Tidak ada challenge aktif yang sesuai filter.</p>
            <p class="text-xs text-zinc-500 mt-1">Coba pilih kategori lain atau reset pencarian Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($challenges as $challenge)
                @php($isSolved = in_array($challenge->id, $solvedChallengeIds, true))
                <div class="rounded-xl border p-5 shadow-sm flex flex-col justify-between transition-all {{ $isSolved ? 'border-emerald-300/80 bg-emerald-50/20 dark:border-emerald-900/50 dark:bg-emerald-950/10' : 'border-zinc-200 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-zinc-700' }}">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300">
                                {{ $challenge->category?->name ?? 'Umum' }}
                            </span>
                            @if($isSolved)
                                <span class="inline-flex items-center gap-1 rounded-md border border-emerald-200 bg-emerald-100 px-2 py-0.5 text-xs font-bold text-emerald-800 dark:border-emerald-800 dark:bg-emerald-900 dark:text-emerald-300">
                                    ✓ Solved
                                </span>
                            @else
                                <span class="font-mono font-bold text-sm text-zinc-900 dark:text-zinc-100">{{ $challenge->points }} PTS</span>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">
                                <a href="{{ route('siswa.challenges.show', $challenge) }}" class="hover:underline">{{ $challenge->title }}</a>
                            </h3>
                            <p class="text-xs text-zinc-500 mt-1 line-clamp-2">
                                {{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($challenge->description)), 130) }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs {{ $isSolved ? 'border-emerald-200/50 dark:border-emerald-900/30' : 'border-zinc-100 dark:border-zinc-800' }}">
                        @if($isSolved)
                            <span class="font-mono text-emerald-700 dark:text-emerald-400 font-bold">+{{ $challenge->points }} PTS Didapatkan</span>
                            <a href="{{ route('siswa.challenges.show', $challenge) }}" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-3 py-1.5 font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200 transition-colors">
                                Detail / Write-up &rarr;
                            </a>
                        @else
                            <span class="text-zinc-400">{{ $challenge->solves_count }} Siswa Selesai</span>
                            <a href="{{ route('siswa.challenges.show', $challenge) }}" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1.5 font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                                Kerjakan &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
