@extends('layouts.app', ['title' => 'Review Write-up Siswa'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-15: Evaluasi Write-up Siswa</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Daftar Pengiriman Write-up</h1>
            <p class="text-sm text-zinc-500">Periksa solusi pengerjaan siswa, berikan status evaluasi, dan catatan umpan balik kualitatif.</p>
        </div>
        <div class="flex items-center gap-3">
            <select class="flex h-9 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                <option value="all">Semua Status</option>
                <option value="pending" selected>Menunggu Review (2)</option>
                <option value="accepted">Diterima</option>
                <option value="needs_improvement">Perlu Ditingkatkan</option>
            </select>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">Jurusan / Kelas</th>
                        <th class="py-3 px-4">Challenge</th>
                        <th class="py-3 px-4">Waktu Submit</th>
                        <th class="py-3 px-4">Status Evaluasi</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Muhammad Faiq</td>
                        <td class="py-3 px-4 text-zinc-500">TKJ (XII-TKJ-1)</td>
                        <td class="py-3 px-4 font-medium text-zinc-800 dark:text-zinc-200">Analisis Lalu Lintas PCAP Telnet</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">22 Nov 2026 14:02</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-medium bg-amber-50 text-amber-700 border border-amber-200 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300">
                                Pending Review
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="/mentor/writeups/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1 font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900">
                                Review &rarr;
                            </a>
                        </td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Dzia Azizi</td>
                        <td class="py-3 px-4 text-zinc-500">RPL (XII-RPL-1)</td>
                        <td class="py-3 px-4 font-medium text-zinc-800 dark:text-zinc-200">SQLi Login Bypass v1</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">22 Nov 2026 14:20</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-medium bg-amber-50 text-amber-700 border border-amber-200 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300">
                                Pending Review
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="/mentor/writeups/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1 font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900">
                                Review &rarr;
                            </a>
                        </td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 bg-zinc-50/30">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Fadhil Ramadhan</td>
                        <td class="py-3 px-4 text-zinc-500">TKJ (XI-TKJ-2)</td>
                        <td class="py-3 px-4 font-medium text-zinc-800 dark:text-zinc-200">Caesar Shift & Base64 Nested</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">21 Nov 2026 16:30</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                                Diterima (Accepted)
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="/mentor/writeups/show" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-3 py-1 font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                Lihat Ulasan
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

