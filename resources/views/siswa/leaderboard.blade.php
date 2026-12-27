@extends('layouts.app', ['title' => 'Leaderboard Peringkat'])
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    @if(request()->routeIs('siswa.leaderboard'))
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight">Leaderboard SiberLatih</h1>
                <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Peringkat berdasarkan total poin. Jika poin sama, siswa yang lebih dulu menyelesaikan challenge terakhir berada di posisi lebih tinggi.</p>
            </div>
            <a href="{{ route('siswa.challenges.index', ['status' => 'unsolved']) }}" class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 dark:bg-emerald-400 dark:text-emerald-950">Lanjut latihan →</a>
        </div>
        @php($position = $students->search(fn ($student) => $student->user_id === auth()->id()))
        @if($position !== false)
            <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-emerald-200 bg-emerald-50 p-5 dark:border-emerald-900 dark:bg-emerald-950/50">
                <div><p class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">Peringkatmu</p><p class="mt-1 text-3xl font-extrabold">#{{ $position + 1 }} <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400">dari {{ $students->count() }} siswa</span></p></div>
                <div><p class="text-xs text-zinc-500">Total poin</p><p class="mt-1 text-xl font-bold">{{ number_format($students->get($position)->total_points, 0, ',', '.') }} PTS</p></div>
                <div><p class="text-xs text-zinc-500">Challenge selesai</p><p class="mt-1 text-xl font-bold">{{ $students->get($position)->user->solves_count }}</p></div>
            </section>
        @endif
    @else
        <h1 class="text-3xl font-bold">Leaderboard SiberLatih</h1>
        <p class="text-sm text-zinc-500">Peringkat berdasarkan total poin dan waktu solve terakhir paling awal.</p>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($students->take(3) as $student)
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 p-5 text-center">
                <div class="text-amber-600 font-bold">#{{ $loop->iteration }}</div>
                <div class="font-semibold">{{ $student->user->name }}</div>
                <div class="font-mono">{{ number_format($student->total_points) }} PTS</div>
            </div>
        @endforeach
    </div>
    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-800">
        <table @class(['w-full text-left text-sm', 'min-w-[640px]' => request()->routeIs('siswa.leaderboard')])>
            <thead class="bg-zinc-100 dark:bg-zinc-900"><tr>
                <th class="p-3">Peringkat</th><th class="p-3">Siswa</th><th class="p-3">Jurusan / Kelas</th><th class="p-3">Solved</th><th class="p-3">Poin</th><th class="p-3">Solve terakhir</th>
            </tr></thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse($students as $student)
                    <tr @class(['bg-emerald-50 dark:bg-emerald-950' => $student->user_id === auth()->id()])>
                        <td class="p-3 font-bold">#{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $student->user->name }} @if($student->user_id === auth()->id()) (Kamu) @endif</td>
                        <td class="p-3">{{ $student->jurusan }} / {{ $student->kelas }}</td>
                        <td class="p-3">{{ $student->user->solves_count }}</td>
                        <td class="p-3 font-mono">{{ number_format($student->total_points) }}</td>
                        <td class="p-3">{{ $student->last_solve_at?->format('d M Y H:i:s') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-zinc-500">Belum ada siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
