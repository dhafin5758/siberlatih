@extends('layouts.app', ['title' => 'Dashboard Pembina'])

@section('content')
<div class="mx-auto max-w-7xl space-y-8 px-4 pt-8 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-zinc-200 pb-6 dark:border-zinc-800">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard Pembina</h1>
            <p class="mt-1 text-sm text-zinc-500">Ringkasan kegiatan di SiberLatih.</p>
        </div>
        <a href="{{ route('pembina.categories.index') }}" class="inline-flex items-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:bg-zinc-800">
            Kelola Kategori
        </a>
    </div>

    <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $label => $count)
            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <dt class="text-xs font-medium text-zinc-600 dark:text-zinc-400">{{ $label }}</dt>
                <dd class="mt-2 font-mono text-3xl font-bold tracking-tight">{{ number_format($count, 0, ',', '.') }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="text-lg font-bold tracking-tight">Pengajuan Mentor Terbaru</h2>
            <ul class="mt-3 divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse ($pendingMentors as $profile)
                    <li class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1 py-3 text-sm">
                        <div>
                            <p class="font-medium">{{ $profile->user->name }}</p>
                            @if ($profile->mentor_type)
                                <p class="text-xs text-zinc-500">{{ ucfirst($profile->mentor_type) }}</p>
                            @endif
                        </div>
                        @if ($profile->created_at)
                            <time datetime="{{ $profile->created_at->toIso8601String() }}" class="text-xs text-zinc-500">{{ $profile->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</time>
                        @endif
                    </li>
                @empty
                    <li class="py-3 text-sm text-zinc-500">Tidak ada pengajuan yang menunggu peninjauan.</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="text-lg font-bold tracking-tight">Aktivitas Terbaru</h2>
            <ul class="mt-3 divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse ($recentActivity as $activity)
                    @php
                        $action = match ($activity->action) {
                            'challenge_created' => 'membuat challenge',
                            'challenge_updated' => 'memperbarui challenge',
                            'challenge_published' => 'mempublikasikan challenge',
                            'challenge_hidden' => 'menyembunyikan challenge',
                            'challenge_unhidden' => 'menampilkan kembali challenge',
                            'challenge_closed' => 'menutup challenge',
                            'flag_solved' => 'menyelesaikan challenge',
                            'material_created' => 'membuat materi',
                            'material_updated' => 'memperbarui materi',
                            'material_published' => 'mempublikasikan materi',
                            'material_hidden' => 'menyembunyikan materi',
                            'material_unhidden' => 'menampilkan kembali materi',
                            'category_created' => 'membuat kategori',
                            'category_updated' => 'memperbarui kategori',
                            'category_activated' => 'mengaktifkan kategori',
                            'category_deactivated' => 'menonaktifkan kategori',
                            'category_deleted' => 'menghapus kategori',
                            default => 'mencatat aktivitas',
                        };
                        $targetName = $activity->meta['title'] ?? $activity->meta['challenge_title'] ?? $activity->meta['name'] ?? null;
                    @endphp
                    <li class="py-3 text-sm">
                        <p>
                            <span class="font-medium">{{ $activity->user->name }}</span>
                            {{ $action }}
                            @if (is_string($targetName))
                                <span class="font-medium">{{ $targetName }}</span>
                            @endif
                        </p>
                        <time datetime="{{ $activity->created_at->toIso8601String() }}" class="text-xs text-zinc-500">{{ $activity->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</time>
                    </li>
                @empty
                    <li class="py-3 text-sm text-zinc-500">Belum ada aktivitas yang tercatat.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection
