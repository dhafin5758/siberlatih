@extends('layouts.app', ['title' => 'Seleksi Mentor'])

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 pt-8 sm:px-6 lg:px-8">
    <header>
        <h1 class="text-2xl font-bold tracking-tight">Seleksi Mentor</h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Tinjau pengajuan dan status akun mentor.</p>
    </header>
    <form method="GET" action="{{ route('pembina.mentor.index') }}" class="flex flex-wrap items-center gap-3">
        <label for="status" class="text-sm font-medium">Status</label>
        <select name="status" id="status" class="rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua status</option>
            @foreach ($statusLabels as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-950">Terapkan</button>
    </form>
    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-100 text-xs text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                <tr>
                    <th scope="col" class="px-4 py-3">Nama</th>
                    <th scope="col" class="px-4 py-3">Jenis mentor</th>
                    <th scope="col" class="px-4 py-3">Status</th>
                    <th scope="col" class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($profiles as $profile)
                    <tr>
                        <td class="px-4 py-3"><div class="font-medium">{{ $profile->user->name }}</div><div class="text-xs text-zinc-500">{{ $profile->user->email }}</div></td>
                        <td class="px-4 py-3">{{ $profile->mentor_type ? ucfirst($profile->mentor_type) : '—' }}</td>
                        <td class="px-4 py-3">{{ $statusLabels[$profile->status] }}</td>
                        <td class="px-4 py-3"><a href="{{ route('pembina.mentor.show', $profile) }}" class="font-medium underline underline-offset-4">Lihat pengajuan</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-zinc-500">Tidak ada pengajuan mentor dengan status ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $profiles->links() }}
</div>
@endsection
