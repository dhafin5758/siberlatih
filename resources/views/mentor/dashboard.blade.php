@extends('layouts.app', ['title' => 'Dashboard Mentor'])

@section('content')
<div class="mx-auto max-w-7xl space-y-8 px-4 pt-8 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-zinc-200 pb-6 dark:border-zinc-800">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard Mentor</h1>
            <p class="mt-1 text-sm text-zinc-500">Halo, {{ $mentorName }}. Ini ringkasan konten yang kamu buat.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('mentor.challenges.create') }}" class="inline-flex items-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200">
                Buat Challenge
            </a>
            <a href="{{ route('mentor.materi.create') }}" class="inline-flex items-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:bg-zinc-800">
                Tambah Materi
            </a>
        </div>
    </div>

    <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $label => $count)
            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <dt class="text-xs font-medium text-zinc-600 dark:text-zinc-400">{{ $label }}</dt>
                <dd class="mt-2 font-mono text-3xl font-bold tracking-tight">{{ number_format($count, 0, ',', '.') }}</dd>
            </div>
        @endforeach
    </dl>

    <section class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 p-5 dark:border-zinc-800">
            <h2 class="text-lg font-bold tracking-tight">Challenge Saya Terbaru</h2>
            <a href="{{ route('mentor.challenges.index') }}" class="text-sm font-semibold underline underline-offset-4">Katalog challenge mentor</a>
        </div>
        <ul class="divide-y divide-zinc-100 dark:divide-zinc-800">
            @forelse ($recentChallenges as $challenge)
                @php
                    $status = match ($challenge->status) {
                        'draft' => 'Draf',
                        'published' => 'Dipublikasikan',
                        'closed' => 'Ditutup',
                        'hidden' => 'Disembunyikan',
                        default => $challenge->status,
                    };
                @endphp
                <li class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 p-5 text-sm">
                    <a href="{{ route('mentor.challenges.edit', $challenge) }}" class="font-medium hover:underline">{{ $challenge->title }}</a>
                    <span class="text-xs text-zinc-600 dark:text-zinc-400">{{ $status }} · {{ number_format($challenge->solves_count, 0, ',', '.') }} penyelesaian</span>
                </li>
            @empty
                <li class="p-5 text-sm text-zinc-500">Kamu belum membuat challenge.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
