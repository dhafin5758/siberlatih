@extends('layouts.app', ['title' => 'Belajar'])

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><h1 class="text-3xl font-extrabold tracking-tight">Belajar keamanan siber</h1><p class="mt-2 max-w-2xl text-sm text-zinc-600 dark:text-zinc-400">Pilih topik untuk membaca panduan dari mentor. Setelah memahami konsepnya, lanjutkan ke latihan CTF terkait.</p></div>
        <a href="{{ route('siswa.challenges.index', $selectedCategory ? ['category' => $selectedCategory] : []) }}" class="rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold hover:border-emerald-500 dark:border-zinc-800 dark:bg-zinc-900">Lihat latihan CTF →</a>
    </div>
    <form method="GET" action="{{ route('siswa.materi.index') }}" class="flex flex-col gap-3 rounded-xl border border-zinc-200 bg-white p-4 sm:flex-row sm:items-end dark:border-zinc-800 dark:bg-zinc-900">
        @if($selectedCategory)<input type="hidden" name="category" value="{{ $selectedCategory }}">@endif
        <label class="flex-1 text-xs font-semibold">Cari materi <input type="search" name="search" value="{{ $search }}" placeholder="Contoh: Wireshark, Caesar Cipher" class="mt-1 block w-full rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2.5 text-sm font-normal focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-700 dark:bg-zinc-950"></label>
        <button type="submit" class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-900">Terapkan</button>
        <a href="{{ route('siswa.materi.index') }}" class="rounded-lg px-3 py-2.5 text-center text-sm font-semibold text-emerald-700 hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-emerald-950">Reset</a>
    </form>
    <nav aria-label="Topik materi" class="flex flex-wrap gap-2">
        <a href="{{ route('siswa.materi.index', array_filter(['search' => $search])) }}" @if(!$selectedCategory) aria-current="page" @endif @class(['rounded-lg px-3 py-2 text-xs font-semibold', 'bg-emerald-700 text-white dark:bg-emerald-400 dark:text-emerald-950' => !$selectedCategory, 'border border-zinc-200 bg-white hover:border-emerald-500 dark:border-zinc-800 dark:bg-zinc-900' => $selectedCategory])>Semua topik</a>
        @foreach($categories as $category)
            <a href="{{ route('siswa.materi.index', array_filter(['category' => $category->id, 'search' => $search])) }}" @if($selectedCategory === $category->id) aria-current="page" @endif @class(['rounded-lg px-3 py-2 text-xs font-semibold', 'bg-emerald-700 text-white dark:bg-emerald-400 dark:text-emerald-950' => $selectedCategory === $category->id, 'border border-zinc-200 bg-white hover:border-emerald-500 dark:border-zinc-800 dark:bg-zinc-900' => $selectedCategory !== $category->id])>{{ $category->name }}</a>
        @endforeach
    </nav>
    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $materials->count() }} materi tersedia</p>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($materials as $material)
            <article class="flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2"><span class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">{{ $material->category?->name ?? 'Umum' }}</span><span class="rounded-md bg-zinc-100 px-2 py-1 text-xs text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">{{ $material->youtube_url ? 'Teks + video' : 'Panduan teks' }}</span></div>
                    <h2 class="mt-4 text-lg font-bold leading-snug"><a href="{{ route('siswa.materi.show', $material) }}" class="hover:text-emerald-700 dark:hover:text-emerald-400">{{ $material->title }}</a></h2>
                    <p class="mt-3 flex-1 text-sm leading-relaxed line-clamp-3 text-zinc-600 dark:text-zinc-400">{{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($material->content, ['html_input' => 'strip', 'allow_unsafe_links' => false])), 150) }}</p>
                    <p class="mt-4 text-xs text-zinc-500 dark:text-zinc-400">Mentor: {{ $material->author?->name ?? 'Mentor' }}</p>
                </div>
                <div class="flex items-center justify-between gap-2 border-t border-zinc-100 px-5 py-4 dark:border-zinc-800"><span class="text-xs text-zinc-500 dark:text-zinc-400">{{ $material->challenges_count ? $material->challenges_count . ' latihan terkait' : 'Materi belajar' }}</span><a href="{{ route('siswa.materi.show', $material) }}" class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950">Baca materi →</a></div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700 sm:col-span-2 lg:col-span-3"><h2 class="font-bold">Materi tidak ditemukan</h2><p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Pilih topik atau kata kunci lain.</p><a href="{{ route('siswa.materi.index') }}" class="mt-4 inline-flex rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">Lihat semua materi</a></div>
        @endforelse
    </div>
</div>
@endsection
