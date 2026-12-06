@extends('layouts.app', ['title' => 'Modul Materi Pembelajaran'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-08: Modul Materi Siswa</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Materi Pembinaan CTF</h1>
            <p class="text-sm text-zinc-500">Pelajari konsep dasar keamanan siber, modul terstruktur, dan video tutorial dari mentor.</p>
        </div>
        <form method="GET" action="{{ route('siswa.materi.index') }}" class="flex items-center gap-2">
            @if($selectedCategory > 0)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul materi..."
                class="flex h-9 w-64 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:placeholder:text-zinc-500">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 h-9 text-xs font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                Cari
            </button>
        </form>
    </div>

    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        <a href="{{ route('siswa.materi.index', array_filter(['search' => $search])) }}"
           class="px-3 py-1.5 rounded-full transition-colors {{ $selectedCategory === 0 ? 'font-semibold bg-zinc-900 text-white dark:bg-zinc-50 dark:text-zinc-900' : 'font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300' }}">
            Semua Modul
        </a>
        @foreach($categories as $category)
            <a href="{{ route('siswa.materi.index', array_filter(['category' => $category->id, 'search' => $search])) }}"
               class="px-3 py-1.5 rounded-full transition-colors {{ $selectedCategory === $category->id ? 'font-semibold bg-zinc-900 text-white dark:bg-zinc-50 dark:text-zinc-900' : 'font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if($materials->isEmpty())
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white p-10 text-center dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Belum ada modul materi yang tersedia.</p>
            <p class="text-xs text-zinc-500 mt-1">Coba ubah filter kategori atau kata kunci pencarian.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($materials as $material)
                <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden flex flex-col justify-between dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center rounded-md border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-medium text-purple-700 dark:border-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                                {{ $material->category?->name ?? 'Umum' }}
                            </span>
                            @if($material->youtube_url)
                                <span class="text-[11px] text-zinc-400 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                    YouTube Embed
                                </span>
                            @else
                                <span class="text-[11px] text-zinc-400">Modul Teks / Markdown</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50 leading-snug">
                            <a href="{{ route('siswa.materi.show', $material) }}" class="hover:underline">{{ $material->title }}</a>
                        </h3>
                        <p class="text-xs text-zinc-500 line-clamp-3">
                            {{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($material->content)), 150) }}
                        </p>
                    </div>
                    <div class="px-5 py-3 border-t border-zinc-100 bg-zinc-50/50 flex items-center justify-between text-xs dark:border-zinc-800 dark:bg-zinc-950/40">
                        <span class="text-zinc-500">Author: {{ $material->author?->name ?? 'Mentor' }}</span>
                        <a href="{{ route('siswa.materi.show', $material) }}" class="font-semibold text-zinc-900 hover:text-emerald-600 dark:text-zinc-100">Buka Materi &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
