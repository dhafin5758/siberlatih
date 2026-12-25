@extends('layouts.app', ['title' => 'Dashboard Mentor'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 dark:bg-purple-950 dark:text-purple-300 border border-purple-200 dark:border-purple-800 mb-2">
                <span>Role: Mentor Aktif (Alumni)</span> &bull; <span>Status: Approved</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Portal Pembina & Mentor SiberLatih</h1>
            <p class="text-sm text-zinc-500 mt-1">Kelola tantangan CTF, publikasikan modul materi terstruktur, dan tinjau write-up siswa.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/mentor/challenges/create" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                + Buat Challenge Baru
            </a>
            <a href="/mentor/materi/create" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-900 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-50 transition-colors">
                + Tambah Materi
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="text-xs font-medium text-zinc-500">Challenge Dipublikasi</div>
            <div class="mt-2 text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">6</div>
            <p class="mt-1 text-xs text-zinc-400">Total soal aktif dibuat</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="text-xs font-medium text-zinc-500">Modul Materi Dibuat</div>
            <div class="mt-2 text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">4</div>
            <p class="mt-1 text-xs text-zinc-400">Teks Markdown & YouTube</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="text-xs font-medium text-zinc-500">Antrean Review Write-up</div>
            <div class="mt-2 text-3xl font-bold font-mono tracking-tight text-amber-600 dark:text-amber-400">3</div>
            <p class="mt-1 text-xs text-amber-600 font-medium">Menunggu evaluasi mentor</p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="text-xs font-medium text-zinc-500">Total Siswa Terbina</div>
            <div class="mt-2 text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">120</div>
            <p class="mt-1 text-xs text-zinc-400">Jurusan TKJ & RPL</p>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="p-5 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">Antrean Write-up Siswa Menunggu Evaluasi</h3>
                <p class="text-xs text-zinc-500">FR-15: Periksa metodologi siswa dan berikan umpan balik kualitatif.</p>
            </div>
            <a href="/mentor/writeups" class="text-xs font-semibold text-zinc-700 hover:text-zinc-900 dark:text-zinc-300 dark:hover:text-zinc-50">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">Challenge</th>
                        <th class="py-3 px-4">Jurusan / Kelas</th>
                        <th class="py-3 px-4">Waktu Kirim</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Muhammad Faiq</td>
                        <td class="py-3 px-4">Analisis Lalu Lintas PCAP Telnet</td>
                        <td class="py-3 px-4 text-zinc-500">TKJ (XII-TKJ-1)</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">22 Nov 2026 14:02</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-amber-50 text-amber-700 border border-amber-200 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300">Menunggu Review</span></td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('mentor.writeups.index') }}" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1 font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900">
                                Review &rarr;
                            </a>
                        </td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Dzia Azizi</td>
                        <td class="py-3 px-4">SQLi Login Bypass v1</td>
                        <td class="py-3 px-4 text-zinc-500">RPL (XII-RPL-1)</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">22 Nov 2026 14:20</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-amber-50 text-amber-700 border border-amber-200 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300">Menunggu Review</span></td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('mentor.writeups.index') }}" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1 font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900">
                                Review &rarr;
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

