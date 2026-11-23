@extends('layouts.app', ['title' => 'Laporan Rekapitulasi Challenge'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">RPT-03 & FR-18: Modul Pelaporan Pembina & Mentor</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Rekapitulasi Challenge CTF</h1>
            <p class="text-sm text-zinc-500">Statistik tingkat kesulitan soal, jumlah siswa yang berhasil menyelesaikan (*solvers*), dan status keterlihatan.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" class="inline-flex items-center gap-1.5 rounded-md border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold text-zinc-700 shadow-sm hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200 transition-colors">
                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zM6 20V4h7v5h5v11H6z"/></svg>
                Export Excel (.xlsx)
            </button>
            <button type="button" class="inline-flex items-center gap-1.5 rounded-md bg-zinc-900 px-3 py-2 text-xs font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                <svg class="w-4 h-4 text-red-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9v-2h2v2zm0-4H9V7h2v5z"/></svg>
                Export PDF
            </button>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-3">
        <h3 class="font-bold text-xs uppercase tracking-wider text-zinc-500">Filter Data Challenge</h3>
        <form action="#" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="space-y-1">
                <label class="text-[11px] font-semibold text-zinc-600 dark:text-zinc-400">Kategori</label>
                <select class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                    <option value="">Semua Kategori</option>
                    <option value="web">Web Exploitation</option>
                    <option value="crypto">Cryptography</option>
                    <option value="forensic">Network Forensics</option>
                    <option value="reverse">Reverse Engineering</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="text-[11px] font-semibold text-zinc-600 dark:text-zinc-400">Status</label>
                <select class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                    <option value="">Semua Status</option>
                    <option value="published" selected>Dipublikasikan</option>
                    <option value="hidden">Disembunyikan (Hidden)</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="text-[11px] font-semibold text-zinc-600 dark:text-zinc-400">Mentor Pembuat</label>
                <select class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                    <option value="">Semua Mentor</option>
                    <option value="dhafin">Mentor Dhafin</option>
                    <option value="faiq">Mentor Faiq</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="button" class="w-full inline-flex items-center justify-center rounded-md bg-zinc-900 h-9 px-3 text-xs font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Judul Soal</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Poin</th>
                        <th class="py-3 px-4">Author Asli</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Jumlah Solver</th>
                        <th class="py-3 px-4 text-right">Rata-rata Waktu Solve</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">SQLi Login Bypass v1</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">Web</span></td>
                        <td class="py-3 px-4 font-mono font-bold">100 PTS</td>
                        <td class="py-3 px-4 text-zinc-500">Mentor Dhafin</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">Published</span></td>
                        <td class="py-3 px-4 text-center font-mono font-bold text-zinc-900 dark:text-zinc-50">18 Siswa</td>
                        <td class="py-3 px-4 text-right font-mono text-zinc-500">24 Menit</td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Analisis Lalu Lintas PCAP Telnet</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">Forensics</span></td>
                        <td class="py-3 px-4 font-mono font-bold">200 PTS</td>
                        <td class="py-3 px-4 text-zinc-500">Mentor Faiq</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">Published</span></td>
                        <td class="py-3 px-4 text-center font-mono font-bold text-zinc-900 dark:text-zinc-50">9 Siswa</td>
                        <td class="py-3 px-4 text-right font-mono text-zinc-500">45 Menit</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

