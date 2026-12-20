@extends('layouts.app', ['title' => 'Daftar Siswa'])

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 pt-8 sm:px-6 lg:px-8">
    <header>
        <h1 class="text-2xl font-bold tracking-tight">Daftar Siswa</h1>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Lihat data akademik dan ringkasan progres siswa.</p>
    </header>
    <form method="GET" action="{{ route('pembina.siswa.index') }}" class="flex flex-wrap items-center gap-3">
        <label for="jurusan" class="text-sm font-medium">Jurusan</label>
        <select id="jurusan" name="jurusan" class="rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <option value="">Semua jurusan</option>
            <option value="TKJ" @selected($jurusan === 'TKJ')>TKJ</option>
            <option value="RPL" @selected($jurusan === 'RPL')>RPL</option>
        </select>
        <button class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-950">Terapkan</button>
    </form>
    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-100 text-xs text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                <tr>
                    <th scope="col" class="px-4 py-3">Nama</th>
                    <th scope="col" class="px-4 py-3">NISN</th>
                    <th scope="col" class="px-4 py-3">Jurusan</th>
                    <th scope="col" class="px-4 py-3">Kelas</th>
                    <th scope="col" class="px-4 py-3">Angkatan</th>
                    <th scope="col" class="px-4 py-3">Penyelesaian</th>
                    <th scope="col" class="px-4 py-3">Poin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($students as $student)
                    <tr>
                        <td class="px-4 py-3">{{ $student->name }}</td>
                        <td class="px-4 py-3">{{ $student->studentProfile->nisn }}</td>
                        <td class="px-4 py-3">{{ $student->studentProfile->jurusan }}</td>
                        <td class="px-4 py-3">{{ $student->studentProfile->kelas }}</td>
                        <td class="px-4 py-3">{{ $student->studentProfile->angkatan }}</td>
                        <td class="px-4 py-3">{{ number_format($student->solves_count, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ number_format($student->studentProfile->total_points, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-zinc-500">Tidak ada siswa yang sesuai dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $students->links() }}
</div>
@endsection
