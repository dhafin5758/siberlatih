@extends('layouts.app', ['title' => 'Kelola Challenge CTF'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-07 & BR-05: Challenge CTF & Kolaborasi Mentor</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Daftar Challenge CTF</h1>
            <p class="text-sm text-zinc-500">Kelola soal CTF (Draft, Published, Closed, Hidden), lampiran file, dan relasi materi.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('mentor.challenges.create') }}" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                + Tambah Challenge Baru
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-200">
            {{ session('status') }}
        </div>
    @endif

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="p-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">Semua Challenge</h3>
            <span class="text-xs text-zinc-400">Total {{ $challenges->count() }} Challenge</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Judul Challenge</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Poin</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Author Asli</th>
                        <th class="py-3 px-4">Solves</th>
                        <th class="py-3 px-4 text-right">Aksi Kolaborasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($challenges as $challenge)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                            <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                                {{ $challenge->title }}
                                @if ($challenge->attachment_path)
                                    <span class="ml-1 text-[10px] font-normal text-zinc-400">(+File)</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">
                                    {{ $challenge->category?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono text-zinc-700 dark:text-zinc-300">{{ $challenge->points }} pts</td>
                            <td class="py-3 px-4">
                                @if ($challenge->status === 'published')
                                    <span class="px-2 py-0.5 rounded font-medium bg-emerald-50 text-emerald-700">Published</span>
                                @elseif ($challenge->status === 'draft')
                                    <span class="px-2 py-0.5 rounded font-medium bg-amber-50 text-amber-700">Draft</span>
                                @elseif ($challenge->status === 'closed')
                                    <span class="px-2 py-0.5 rounded font-medium bg-red-50 text-red-700">Closed</span>
                                @else
                                    <span class="px-2 py-0.5 rounded font-medium bg-zinc-100 text-zinc-600">Hidden</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-zinc-500">{{ $challenge->author?->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-zinc-500">{{ $challenge->solves_count }}</td>
                            <td class="py-3 px-4 text-right space-x-1">
                                <a href="{{ route('mentor.challenges.edit', $challenge) }}" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                    {{ $challenge->author_id === auth()->id() ? 'Edit' : 'Edit Kolaborasi' }}
                                </a>
                                @if ($challenge->status !== 'closed')
                                    <form method="POST" action="{{ route('mentor.challenges.close', $challenge) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center rounded border border-amber-200 bg-amber-50 px-2 py-1 text-[11px] font-medium text-amber-700 hover:bg-amber-100">
                                            Tutup
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('mentor.challenges.toggle-hide', $challenge) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                        {{ $challenge->status === 'hidden' ? 'Unhide' : 'Hide' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 px-4 text-center text-zinc-500">Belum ada challenge.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
