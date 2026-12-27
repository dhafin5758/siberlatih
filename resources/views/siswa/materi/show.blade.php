@extends('layouts.app', ['title' => $material->title])

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
    <nav aria-label="Lokasi halaman" class="flex flex-wrap items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400"><a href="{{ route('siswa.materi.index') }}" class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400">← Semua materi</a><span aria-hidden="true">/</span><a href="{{ route('siswa.materi.index', ['category' => $material->category_id]) }}" class="hover:underline">{{ $material->category?->name ?? 'Umum' }}</a></nav>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="max-w-3xl"><p class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">{{ $material->category?->name ?? 'Umum' }} · {{ $youtubeEmbedUrl ? 'Materi teks & video' : 'Panduan teks' }}</p><h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $material->title }}</h1><p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Oleh {{ $material->author?->name ?? 'Mentor' }}</p></div>
        <a href="#latihan-terkait" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-800 hover:bg-emerald-100 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">Lanjut ke latihan ↓</a>
    </div>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <article class="min-w-0 space-y-5">
            @if($youtubeEmbedUrl)
                <div class="overflow-hidden rounded-xl border border-zinc-200 bg-black dark:border-zinc-800"><iframe class="aspect-video w-full" src="{{ $youtubeEmbedUrl }}" title="{{ $material->title }}" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
            @endif
            <div class="rounded-xl border border-zinc-200 bg-white p-5 sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
                <h2 class="mb-5 text-lg font-bold">Materi pembelajaran</h2>
                <div class="space-y-4 text-[15px] leading-7 text-zinc-700 dark:text-zinc-300 wrap-break-word [&_h1]:text-2xl [&_h1]:font-bold [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-zinc-900 [&_h2]:dark:text-zinc-100 [&_h3]:text-lg [&_h3]:font-semibold [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_a]:text-emerald-700 [&_a]:underline [&_a]:dark:text-emerald-400 [&_code]:font-mono [&_code]:text-xs [&_code]:bg-zinc-100 [&_code]:dark:bg-zinc-800 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded [&_pre]:rounded-lg [&_pre]:bg-zinc-900 [&_pre]:text-zinc-100 [&_pre]:p-4 [&_pre]:overflow-x-auto [&_pre_code]:bg-transparent [&_pre_code]:p-0 [&_img]:max-w-full">
                    {!! $renderedContent !!}
                </div>
            </div>
        </article>
        <aside id="latihan-terkait" class="scroll-mt-36 space-y-4 lg:sticky lg:top-24">
            <section class="rounded-xl border border-emerald-200 bg-white p-5 dark:border-emerald-900 dark:bg-zinc-900">
                <h2 class="text-lg font-bold">Langkah berikutnya</h2>
                <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">Sudah membaca materi? Uji pemahamanmu dengan challenge berikut.</p>
                @forelse($material->challenges as $challenge)
                    @php($isSolved = in_array($challenge->id, $solvedChallengeIds, true))
                    <div class="mt-3 rounded-lg border border-zinc-200 p-3 dark:border-zinc-800">
                        <div class="flex items-center justify-between gap-2"><x-challenge-difficulty :challenge="$challenge"/><span class="text-xs font-semibold {{ $isSolved ? 'text-emerald-700 dark:text-emerald-300' : 'text-zinc-500 dark:text-zinc-400' }}">{{ $isSolved ? '✓ Selesai' : $challenge->points . ' PTS' }}</span></div>
                        <p class="mt-2 text-sm font-semibold">{{ $challenge->title }}</p>
                        <a href="{{ route('siswa.challenges.show', $challenge) }}" class="mt-3 block rounded-lg bg-emerald-700 px-3 py-2.5 text-center text-sm font-semibold text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950">{{ $isSolved ? 'Lihat hasil' : 'Coba challenge' }} →</a>
                    </div>
                @empty
                    <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">Belum ada challenge yang ditautkan langsung ke materi ini.</p>
                @endforelse
                <a href="{{ route('siswa.challenges.index', ['category' => $material->category_id]) }}" class="mt-4 block rounded-lg border border-zinc-200 px-3 py-2.5 text-center text-sm font-semibold hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">Semua latihan topik ini</a>
            </section>
            <a href="{{ route('siswa.materi.index', ['category' => $material->category_id]) }}" class="block rounded-lg border border-zinc-200 bg-white px-4 py-3 text-center text-sm font-semibold hover:border-emerald-400 dark:border-zinc-800 dark:bg-zinc-900">← Materi dalam topik ini</a>
        </aside>
    </div>
</div>
@endsection
