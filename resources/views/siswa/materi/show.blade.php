@extends('layouts.app', ['title' => $material->title])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <nav class="flex items-center gap-2 text-xs text-zinc-500">
        <a href="{{ route('siswa.dashboard') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100">Dashboard</a>
        <span>/</span>
        <a href="{{ route('siswa.materi.index') }}" class="hover:text-zinc-900 dark:hover:text-zinc-100">Materi</a>
        <span>/</span>
        <span class="text-zinc-900 dark:text-zinc-100 font-medium">{{ $material->title }}</span>
    </nav>

    <div class="space-y-3 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center rounded-md border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:border-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                {{ $material->category?->name ?? 'Umum' }}
            </span>
            <span class="text-xs text-zinc-400">&bull; Dipublikasikan {{ $material->updated_at?->format('d M Y') }}</span>
        </div>
        <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-zinc-50">
            {{ $material->title }}
        </h1>
        <div class="flex items-center gap-3 text-xs text-zinc-500">
            <span>Dibuat oleh: <strong class="text-zinc-700 dark:text-zinc-300">{{ $material->author?->name ?? 'Mentor' }}</strong></span>
        </div>
    </div>

    @if($youtubeEmbedUrl)
        <div class="rounded-xl border border-zinc-200 overflow-hidden bg-black shadow-sm dark:border-zinc-800">
            <div class="aspect-video w-full">
                <iframe class="w-full h-full"
                    src="{{ $youtubeEmbedUrl }}"
                    title="{{ $material->title }}"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    @endif

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="space-y-4 text-sm leading-relaxed text-zinc-700 dark:text-zinc-300 [&_h2]:text-lg [&_h2]:font-bold [&_h2]:text-zinc-900 [&_h2]:dark:text-zinc-100 [&_h2]:pt-2 [&_h3]:text-base [&_h3]:font-semibold [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_code]:font-mono [&_code]:text-xs [&_code]:bg-zinc-100 [&_code]:dark:bg-zinc-800 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded [&_pre]:rounded-lg [&_pre]:bg-zinc-900 [&_pre]:text-zinc-100 [&_pre]:p-4 [&_pre]:overflow-x-auto [&_pre_code]:bg-transparent [&_pre_code]:p-0">
            {!! $renderedContent !!}
        </div>
    </div>

    @if($material->challenges->isNotEmpty())
        <div class="p-6 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 space-y-3">
            <div>
                <h4 class="font-semibold text-sm text-zinc-900 dark:text-zinc-50">Siap Menguji Pemahaman Anda?</h4>
                <p class="text-xs text-zinc-500">Materi ini terhubung langsung dengan challenge latihan CTF berikut:</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach($material->challenges as $relatedChallenge)
                    <a href="{{ route('siswa.challenges.show', $relatedChallenge) }}"
                       class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-xs font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                        {{ $relatedChallenge->title }} ({{ $relatedChallenge->points }} PTS) &rarr;
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
