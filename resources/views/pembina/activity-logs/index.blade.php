@extends('layouts.app', ['title' => 'Log Aktivitas'])

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 pt-8 sm:px-6 lg:px-8">
    <header>
        <h1 class="text-2xl font-bold tracking-tight">Log Aktivitas</h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Lihat riwayat keputusan pembina dan aktivitas di SiberLatih.</p>
    </header>
    <form method="GET" action="{{ route('pembina.activity-logs.index') }}" class="flex flex-wrap items-center gap-3">
        <label for="action" class="text-sm font-medium">Jenis aksi</label>
        <select id="action" name="action" class="rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua aksi</option>
            @foreach ($actionLabels as $value => $label)
                <option value="{{ $value }}" @selected($action === $value)>{{ ucfirst($label) }}</option>
            @endforeach
        </select>
        <button class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-950">Terapkan</button>
    </form>
    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-100 text-xs text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                <tr>
                    <th scope="col" class="px-4 py-3">Waktu</th>
                    <th scope="col" class="px-4 py-3">Pelaku</th>
                    <th scope="col" class="px-4 py-3">Peran</th>
                    <th scope="col" class="px-4 py-3">Aksi</th>
                    <th scope="col" class="px-4 py-3">Target</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($logs as $log)
                    <tr>
                        <td class="px-4 py-3"><time datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</time></td>
                        <td class="px-4 py-3">{{ $log->user->name }}</td>
                        <td class="px-4 py-3">{{ ucfirst($log->user->role) }}</td>
                        <td class="px-4 py-3">{{ ucfirst($log->actionLabel()) }}</td>
                        <td class="px-4 py-3">{{ $log->targetLabel() ?? '—' }} @if(isset($log->meta['previous_status'], $log->meta['status'])) <span class="block text-xs text-zinc-500">{{ $log->meta['previous_status'] }} → {{ $log->meta['status'] }}</span> @endif</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-zinc-500">Tidak ada aktivitas yang sesuai dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
</div>
@endsection
