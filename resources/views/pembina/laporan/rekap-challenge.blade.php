@extends('layouts.app', ['title' => 'Laporan Rekap Challenge (RPT-02)'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-17 / RPT-02: Rekap Challenge</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Laporan Rekap Challenge</h1>
            <p class="text-sm text-zinc-500">Filter berdasarkan kategori, kesulitan (rentang poin), mentor pembuat, dan periode.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pembina.laporan.rekap-challenge', array_merge(request()->query(), ['export' => 'pdf'])) }}" class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                Export PDF
            </a>
            <a href="{{ route('pembina.laporan.rekap-challenge', array_merge(request()->query(), ['export' => 'xlsx'])) }}" class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                Export Excel (.xlsx)
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('pembina.laporan.rekap-challenge') }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-3 rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <select name="category_id" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($filters['category_id'] == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="difficulty" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua Kesulitan</option>
            <option value="easy" @selected($filters['difficulty'] === 'easy')>Easy (&le; 150 pts)</option>
            <option value="medium" @selected($filters['difficulty'] === 'medium')>Medium (151-300 pts)</option>
            <option value="hard" @selected($filters['difficulty'] === 'hard')>Hard (&gt; 300 pts)</option>
        </select>
        <select name="mentor_id" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua Mentor</option>
            @foreach ($mentors as $mentor)
                <option value="{{ $mentor->id }}" @selected($filters['mentor_id'] == $mentor->id)>{{ $mentor->name }}</option>
            @endforeach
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
                        <th class="py-3 px-4">Judul Challenge</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Kesulitan</th>
                        <th class="py-3 px-4">Poin</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Author</th>
                        <th class="py-3 px-4">Total Solve</th>
                        <th class="py-3 px-4">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($challenges as $row)
                        <tr>
                            <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">{{ $row['title'] }}</td>
                            <td class="py-3 px-4">{{ $row['category'] }}</td>
                            <td class="py-3 px-4">{{ $row['difficulty'] }}</td>
                            <td class="py-3 px-4 font-mono">{{ $row['points'] }} pts</td>
                            <td class="py-3 px-4">{{ $row['status'] }}</td>
                            <td class="py-3 px-4">{{ $row['author'] }}</td>
                            <td class="py-3 px-4">{{ $row['solves_count'] }}</td>
                            <td class="py-3 px-4 text-zinc-500">{{ $row['created_at'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-6 px-4 text-center text-zinc-500">Tidak ada challenge sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
