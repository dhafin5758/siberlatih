@extends('layouts.app', ['title' => 'Laporan Aktivitas Mentor'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">RPT-02 & FR-19: Modul Pelaporan Pembina</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Rekapitulasi Aktivitas Mentor</h1>
            <p class="text-sm text-zinc-500">Pantau produktivitas mentor dalam membuat materi pembinaan, soal CTF, dan evaluasi write-up siswa.</p>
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
        <h3 class="font-bold text-xs uppercase tracking-wider text-zinc-500">Filter Aktivitas Mentor</h3>
        <form action="#" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="space-y-1">
                <label class="text-[11px] font-semibold text-zinc-600 dark:text-zinc-400">Jenis Mentor</label>
                <select class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                    <option value="">Semua Mentor</option>
                    <option value="alumni" selected>Alumni SMKN 4 Bandung</option>
                    <option value="eksternal">Praktisi Eksternal</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="text-[11px] font-semibold text-zinc-600 dark:text-zinc-400">Dari Tanggal</label>
                <input type="date" value="2026-11-01" class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-xs shadow-sm dark:border-zinc-800">
            </div>
            <div class="space-y-1">
                <label class="text-[11px] font-semibold text-zinc-600 dark:text-zinc-400">Sampai Tanggal</label>
                <input type="date" value="2026-11-30" class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-xs shadow-sm dark:border-zinc-800">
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
                        <th class="py-3 px-4">Nama Mentor</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-center">Modul Materi Dibuat</th>
                        <th class="py-3 px-4 text-center">Challenge CTF Dibuat</th>
                        <th class="py-3 px-4 text-center">Write-up Dievaluasi</th>
                        <th class="py-3 px-4 text-right">Status Akun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Muhammad Dhafin</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950 dark:text-purple-300">Alumni 2022</span></td>
                        <td class="py-3 px-4 text-center font-mono font-medium">3 Modul</td>
                        <td class="py-3 px-4 text-center font-mono font-medium">4 Soal</td>
                        <td class="py-3 px-4 text-center font-mono font-bold text-purple-600">8 Siswa</td>
                        <td class="py-3 px-4 text-right"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">Approved</span></td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Faiq Ramadhan</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950 dark:text-purple-300">Alumni 2022</span></td>
                        <td class="py-3 px-4 text-center font-mono font-medium">2 Modul</td>
                        <td class="py-3 px-4 text-center font-mono font-medium">3 Soal</td>
                        <td class="py-3 px-4 text-center font-mono font-bold text-purple-600">6 Siswa</td>
                        <td class="py-3 px-4 text-right"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">Approved</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

