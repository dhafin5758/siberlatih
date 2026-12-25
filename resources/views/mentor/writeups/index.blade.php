@extends('layouts.app', ['title' => 'Review Write-up Siswa'])
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <h1 class="text-2xl font-bold">Daftar Pengiriman Write-up</h1>
    <form method="GET" class="flex gap-3">
        <select name="status" class="rounded-md border border-zinc-200 dark:border-zinc-800 bg-transparent p-2">
            @foreach(['all' => 'Semua status', 'submitted' => 'Menunggu review', 'accepted' => 'Diterima', 'needs_revision' => 'Perlu Revisi'] as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="rounded-md border px-4">Filter</button>
    </form>
    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-800">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-100 dark:bg-zinc-900"><tr><th class="p-3">Siswa</th><th class="p-3">Challenge</th><th class="p-3">Waktu</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse($writeups as $writeup)
                    <tr><td class="p-3">{{ $writeup->solve->user->name }}</td><td class="p-3">{{ $writeup->solve->challenge->title }}</td><td class="p-3">{{ $writeup->created_at->format('d M Y H:i') }}</td><td class="p-3">{{ ['submitted' => 'Menunggu review', 'accepted' => 'Diterima', 'needs_revision' => 'Perlu Revisi'][$writeup->status] }}</td><td class="p-3"><a class="underline" href="{{ route('mentor.writeups.show', $writeup) }}">Lihat write-up</a></td></tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-zinc-500">Belum ada write-up.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $writeups->links() }}
</div>
@endsection
