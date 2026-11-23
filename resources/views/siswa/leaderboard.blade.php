@extends('layouts.app', ['title' => 'Leaderboard Peringkat'])

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <div class="text-center max-w-xl mx-auto space-y-2">
        <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-13 & BR-05: Papan Peringkat</span>
        <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-zinc-50">Leaderboard SiberLatih</h1>
        <p class="text-xs text-zinc-500">
            Peringkat akumulasi poin CTF. Bila skor seri, penentuan peringkat ditentukan oleh waktu penyelesaian challenge terakhir (earliest last solve timestamp).
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end pt-4 max-w-3xl mx-auto">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 text-center shadow-sm dark:border-zinc-800 dark:bg-zinc-900 order-2 md:order-1">
            <div class="w-12 h-12 mx-auto rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center font-bold text-zinc-700 dark:text-zinc-200 mb-2">
                2
            </div>
            <div class="font-bold text-sm text-zinc-900 dark:text-zinc-100">Dzia Azizi</div>
            <div class="text-[11px] text-zinc-500">RPL &bull; Kelas XII-RPL-1</div>
            <div class="mt-2 font-mono font-bold text-base text-zinc-900 dark:text-zinc-50">850 PTS</div>
            <div class="text-[10px] text-zinc-400 mt-0.5">Solve: 14:15 WIB</div>
        </div>

        <div class="rounded-xl border-2 border-amber-400 bg-white p-6 text-center shadow-md dark:border-amber-500 dark:bg-zinc-900 order-1 md:order-2 -translate-y-2">
            <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300 mb-2">
                🏆 RANK 1
            </span>
            <div class="w-14 h-14 mx-auto rounded-full bg-amber-50 dark:bg-amber-950/60 text-amber-600 flex items-center justify-center font-extrabold text-lg mb-2 border border-amber-300">
                1
            </div>
            <div class="font-bold text-base text-zinc-900 dark:text-zinc-100">Muhammad Faiq</div>
            <div class="text-[11px] text-zinc-500">TKJ &bull; Kelas XII-TKJ-1</div>
            <div class="mt-2 font-mono font-extrabold text-xl text-amber-600 dark:text-amber-400">1.050 PTS</div>
            <div class="text-[10px] text-zinc-400 mt-0.5">Solve: 13:40 WIB</div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 text-center shadow-sm dark:border-zinc-800 dark:bg-zinc-900 order-3">
            <div class="w-12 h-12 mx-auto rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center font-bold text-zinc-700 dark:text-zinc-200 mb-2">
                3
            </div>
            <div class="font-bold text-sm text-zinc-900 dark:text-zinc-100">Fadhil Ramadhan</div>
            <div class="text-[11px] text-zinc-500">TKJ &bull; Kelas XI-TKJ-2</div>
            <div class="mt-2 font-mono font-bold text-base text-zinc-900 dark:text-zinc-50">850 PTS</div>
            <div class="text-[10px] text-zinc-400 mt-0.5">Solve: 14:30 WIB (Tie-break)</div>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="p-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">Peringkat Keseluruhan Siswa</h3>
            <span class="text-xs text-zinc-400">Total 120 Siswa Terdaftar</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4 w-16">Peringkat</th>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">Jurusan</th>
                        <th class="py-3 px-4">Kelas</th>
                        <th class="py-3 px-4 text-center">Challenge Solved</th>
                        <th class="py-3 px-4 text-right">Total Poin</th>
                        <th class="py-3 px-4 text-right">Waktu Solve Terakhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-bold text-amber-600">#1</td>
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Muhammad Faiq</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">TKJ</span></td>
                        <td class="py-3 px-4 text-zinc-500">XII-TKJ-1</td>
                        <td class="py-3 px-4 text-center font-mono">11 Soal</td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-zinc-900 dark:text-zinc-50">1.050 PTS</td>
                        <td class="py-3 px-4 text-right text-zinc-400 font-mono text-[11px]">22 Nov 2026 13:40:12</td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-bold text-zinc-500">#2</td>
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Dzia Azizi</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">RPL</span></td>
                        <td class="py-3 px-4 text-zinc-500">XII-RPL-1</td>
                        <td class="py-3 px-4 text-center font-mono">9 Soal</td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-zinc-900 dark:text-zinc-50">850 PTS</td>
                        <td class="py-3 px-4 text-right text-zinc-400 font-mono text-[11px]">22 Nov 2026 14:15:00</td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-bold text-amber-700">#3</td>
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Fadhil Ramadhan</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">TKJ</span></td>
                        <td class="py-3 px-4 text-zinc-500">XI-TKJ-2</td>
                        <td class="py-3 px-4 text-center font-mono">9 Soal</td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-zinc-900 dark:text-zinc-50">850 PTS</td>
                        <td class="py-3 px-4 text-right text-zinc-400 font-mono text-[11px]">22 Nov 2026 14:30:45</td>
                    </tr>
                    <tr class="bg-emerald-50/40 dark:bg-emerald-950/20 font-medium">
                        <td class="py-3 px-4 font-bold text-emerald-600">#4 (Kamu)</td>
                        <td class="py-3 px-4 font-bold text-zinc-900 dark:text-zinc-50">Siswa TKJ-1</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">TKJ</span></td>
                        <td class="py-3 px-4 text-zinc-600 dark:text-zinc-300">XI-TKJ-1</td>
                        <td class="py-3 px-4 text-center font-mono">8 Soal</td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">750 PTS</td>
                        <td class="py-3 px-4 text-right text-zinc-400 font-mono text-[11px]">22 Nov 2026 15:00:20</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

