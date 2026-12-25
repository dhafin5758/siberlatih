@extends('layouts.app', ['title' => 'Laporan Aktivitas Mentor (RPT-03)'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-18 / RPT-03: Rekap Aktivitas Mentor</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Laporan Aktivitas Mentor</h1>
            <p class="text-sm text-zinc-500">Filter berdasarkan jenis mentor (alumni, guru, expert) dan periode aktivitas.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pembina.laporan.aktivitas-mentor', array_merge(request()->query(), ['export' => 'pdf'])) }}" class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                Export PDF
            </a>
            <a href="{{ route('pembina.laporan.aktivitas-mentor', array_merge(request()->query(), ['export' => 'xlsx'])) }}" class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                Export Excel (.xlsx)
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('pembina.laporan.aktivitas-mentor') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <select name="mentor_type" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua Jenis Mentor</option>
            <option value="alumni" @selected($filters['mentor_type'] === 'alumni')>Alumni</option>
            <option value="guru" @selected($filters['mentor_type'] === 'guru')>Guru</option>
            <option value="expert" @selected($filters['mentor_type'] === 'expert')>Expert</option>
        </select>
        <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950" />
        <div class="flex gap-2">
            <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="w-full rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950" />
            <button type="submit" class="rounded-md bg-zinc-900 px-3 py-1.5 text-xs font-semibold text-white dark:bg-zinc-50 dark:text-zinc-900">Filter</button>
        </div>
    </form>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Nama Mentor</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Jenis Mentor</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Materi</th>
                        <th class="py-3 px-4">Challenge</th>
                        <th class="py-3 px-4">Total Aktivitas</th><th class="py-3 px-4">Write-up Direview</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($mentors as $row)
                        <tr>
                            <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">{{ $row['name'] }}</td>
                            <td class="py-3 px-4 text-zinc-600 dark:text-zinc-300">{{ $row['email'] }}</td>
                            <td class="py-3 px-4 uppercase">{{ $row['mentor_type'] }}</td>
                            <td class="py-3 px-4">{{ $row['status'] }}</td>
                            <td class="py-3 px-4">{{ $row['materials_count'] }}</td>
                            <td class="py-3 px-4">{{ $row['challenges_count'] }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $row['activities_count'] }}</td><td class="py-3 px-4 font-semibold">{{ $row['reviewed_writeups_count'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-6 px-4 text-center text-zinc-500">Tidak ada data mentor sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
