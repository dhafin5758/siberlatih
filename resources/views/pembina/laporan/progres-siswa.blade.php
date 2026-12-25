@extends('layouts.app', ['title' => 'Laporan Progres Siswa (RPT-01)'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-16 / RPT-01: Rekap Progres Siswa</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Laporan Progres Siswa</h1>
            <p class="text-sm text-zinc-500">Filter berdasarkan jurusan (TKJ/RPL), kelas, angkatan, kategori, dan periode solve.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pembina.laporan.progres-siswa', array_merge(request()->query(), ['export' => 'pdf'])) }}" class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                Export PDF
            </a>
            <a href="{{ route('pembina.laporan.progres-siswa', array_merge(request()->query(), ['export' => 'xlsx'])) }}" class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                Export Excel (.xlsx)
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('pembina.laporan.progres-siswa') }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-3 rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <select name="jurusan" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua Jurusan</option>
            <option value="TKJ" @selected($filters['jurusan'] === 'TKJ')>TKJ</option>
            <option value="RPL" @selected($filters['jurusan'] === 'RPL')>RPL</option>
        </select>
        <select name="kelas" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua Kelas</option>
            @foreach ($kelasList as $kelas)
                <option value="{{ $kelas }}" @selected($filters['kelas'] === $kelas)>{{ $kelas }}</option>
            @endforeach
        </select>
        <select name="angkatan" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua Angkatan</option>
            @foreach ($angkatanList as $angkatan)
                <option value="{{ $angkatan }}" @selected($filters['angkatan'] == $angkatan)>{{ $angkatan }}</option>
            @endforeach
        </select>
        <select name="category_id" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($filters['category_id'] == $category->id)>{{ $category->name }}</option>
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
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">NISN</th>
                        <th class="py-3 px-4">Jurusan</th>
                        <th class="py-3 px-4">Kelas</th>
                        <th class="py-3 px-4">Angkatan</th>
                        <th class="py-3 px-4">Solves</th><th class="py-3 px-4">Write-up Diterima</th>
                        <th class="py-3 px-4">Total Poin</th>
                        <th class="py-3 px-4">Solve Terakhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($students as $row)
                        <tr>
                            <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">{{ $row['name'] }}</td>
                            <td class="py-3 px-4 font-mono text-zinc-600 dark:text-zinc-300">{{ $row['nisn'] }}</td>
                            <td class="py-3 px-4">{{ $row['jurusan'] }}</td>
                            <td class="py-3 px-4">{{ $row['kelas'] }}</td>
                            <td class="py-3 px-4">{{ $row['angkatan'] }}</td>
                            <td class="py-3 px-4">{{ $row['solves_count'] }}</td><td class="py-3 px-4">{{ $row['accepted_writeups_count'] }}</td>
                            <td class="py-3 px-4 font-mono font-semibold">{{ $row['points_total'] }} pts</td>
                            <td class="py-3 px-4 text-zinc-500">{{ $row['last_solve_at'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-6 px-4 text-center text-zinc-500">Tidak ada data siswa sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
