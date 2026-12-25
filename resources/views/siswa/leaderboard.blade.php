@extends('layouts.app', ['title' => 'Leaderboard Peringkat'])
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <h1 class="text-3xl font-bold">Leaderboard SiberLatih</h1>
    <p class="text-sm text-zinc-500">Peringkat berdasarkan total poin dan waktu solve terakhir paling awal.</p>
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
        <table class="w-full text-left text-sm">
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
