@extends('layouts.app', ['title' => 'Write-up Saya'])

@section('content')
<div class="mx-auto max-w-4xl space-y-5 px-4 pt-6 sm:px-6 sm:pt-8">
    <a href="{{ route('siswa.writeups.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-400">← Semua write-up saya</a>
    <div><p class="text-xs font-semibold text-zinc-500 dark:text-zinc-400">Write-up challenge</p><h1 class="mt-1 text-3xl font-extrabold tracking-tight">{{ $writeup->solve->challenge->title }}</h1><p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Dikirim {{ $writeup->created_at->format('d M Y H:i') }}</p></div>
    <section class="rounded-xl border border-zinc-200 bg-white p-5 sm:p-6 dark:border-zinc-800 dark:bg-zinc-900"><div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-lg font-bold">Status evaluasi</h2><span @class(['rounded-lg px-3 py-1.5 text-sm font-semibold', 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' => $writeup->status === 'accepted', 'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-300' => $writeup->status === 'needs_revision', 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300' => $writeup->status === 'submitted'])>{{ ['submitted' => 'Menunggu review', 'accepted' => 'Diterima', 'needs_revision' => 'Perlu Revisi'][$writeup->status] }}</span></div>
        @if($writeup->feedback)
            <p class="mt-4 text-xs font-semibold text-zinc-500 dark:text-zinc-400">Umpan balik {{ $writeup->reviewer?->name ?? 'mentor' }}</p><p class="mt-2 whitespace-pre-wrap wrap-break-word text-sm leading-relaxed">{{ $writeup->feedback }}</p>
        @else<p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">Mentor belum memberi umpan balik. Kembali ke halaman ini untuk mengecek hasil evaluasi.</p>@endif
        @if($writeup->status === 'needs_revision')<p class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800 dark:bg-amber-950 dark:text-amber-200">Gunakan masukan mentor untuk memperbaiki cara pengerjaan pada latihan berikutnya. Write-up ini bersifat final.</p>@endif
    </section>
    <section class="rounded-xl border border-zinc-200 bg-white p-5 sm:p-6 dark:border-zinc-800 dark:bg-zinc-900"><h2 class="font-bold">Solusi yang kamu kirim</h2><div class="mt-4 whitespace-pre-wrap wrap-break-word text-sm leading-relaxed text-zinc-700 dark:text-zinc-300">{{ $writeup->content }}</div></section>
    <div class="flex flex-wrap gap-3">
        @if($writeup->solve->challenge->status === 'published')<a href="{{ route('siswa.challenges.show', $writeup->solve->challenge) }}" class="rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold hover:border-emerald-500 dark:border-zinc-800 dark:bg-zinc-900">Kembali ke challenge</a>@endif
        <a href="{{ route('siswa.challenges.index', ['status' => 'unsolved']) }}" class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950">Lanjut latihan →</a>
    </div>
</div>
@endsection
