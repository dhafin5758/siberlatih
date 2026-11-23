@extends('layouts.app', ['title' => 'Dashboard Pembina'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 border border-blue-200 dark:border-blue-800 mb-2">
                <span>Role: Pembina (Guru SMKN 4)</span> &bull; <span>Hak Akses Penuh</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Panel Kendali Pembina SiberLatih</h1>
            <p class="text-sm text-zinc-500 mt-1">Pantau progres siswa TKJ/RPL, kelola persetujuan calon mentor, pantau activity log, dan ekspor laporan.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/pembina/mentor" class="relative inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                <span>Verifikasi Mentor</span>
                <span class="ml-2 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-amber-500 text-white">2 Pending</span>
            </a>
            <a href="/pembina/laporan/progres-siswa" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-900 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-50 transition-colors">
                Rekap & Ekspor Laporan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between text-zinc-500 text-xs font-medium">
                <span>Siswa Aktif Terdaftar</span>
                <span class="p-1.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">120</div>
            <p class="mt-1 text-xs text-zinc-500">68 TKJ &bull; 52 RPL</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between text-zinc-500 text-xs font-medium">
                <span>Pengajuan Calon Mentor</span>
                <span class="p-1.5 rounded-md bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono tracking-tight text-amber-600 dark:text-amber-400">2</div>
            <p class="mt-1 text-xs text-amber-600 font-medium">Perlu review CV & persetujuan</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between text-zinc-500 text-xs font-medium">
                <span>Challenge CTF Aktif</span>
                <span class="p-1.5 rounded-md bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">24</div>
            <p class="mt-1 text-xs text-zinc-500">1 soal berstatus Hidden</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between text-zinc-500 text-xs font-medium">
                <span>Total Flag Solved Siswa</span>
                <span class="p-1.5 rounded-md bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
            </div>
            <div class="mt-2 text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">342</div>
            <p class="mt-1 text-xs text-emerald-600 font-medium">+48 solve hari ini</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Calon Mentor Menunggu Review</h2>
                    <p class="text-xs text-zinc-500">FR-03 & BR-01: Verifikasi berkas CV sebelum hak akses mentor aktif.</p>
                </div>
                <a href="/pembina/mentor" class="text-xs font-semibold text-zinc-700 hover:text-zinc-900 dark:text-zinc-300">Semua Mentor &rarr;</a>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between p-4 rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-sm text-zinc-900 dark:text-zinc-100">Budi Santoso, S.Kom</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-purple-100 text-purple-800 dark:bg-purple-950 dark:text-purple-300">Alumni 2021</span>
                        </div>
                        <p class="text-xs text-zinc-500">CV: <span class="font-mono text-zinc-700 dark:text-zinc-300">cv_budi_ctf_expert.pdf</span> (2.1 MB)</p>
                        <span class="text-[11px] text-zinc-400">Mendaftar: 22 Nov 2026, 11:30 WIB</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="/pembina/mentor/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                            Tinjau CV &rarr;
                        </a>
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-sm text-zinc-900 dark:text-zinc-100">Rian Pratama</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-purple-100 text-purple-800 dark:bg-purple-950 dark:text-purple-300">Alumni 2022</span>
                        </div>
                        <p class="text-xs text-zinc-500">CV: <span class="font-mono text-zinc-700 dark:text-zinc-300">portofolio_rian_reverse.pdf</span> (1.8 MB)</p>
                        <span class="text-[11px] text-zinc-400">Mendaftar: 22 Nov 2026, 09:15 WIB</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="/pembina/mentor/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                            Tinjau CV &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Log Aktivitas Sistem Terkini</h2>
                    <p class="text-xs text-zinc-500">FR-16: Audit trail aksi penting pengguna secara real-time.</p>
                </div>
                <a href="/pembina/activity-logs" class="text-xs font-semibold text-zinc-700 hover:text-zinc-900 dark:text-zinc-300">Lihat Log Lengkap &rarr;</a>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
                <div class="flex items-start gap-3 text-xs pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 shrink-0"></span>
                    <div class="flex-1 space-y-0.5">
                        <p class="text-zinc-800 dark:text-zinc-200">
                            <strong>Muhammad Faiq (Siswa TKJ)</strong> berhasil menyelesaikan challenge <span class="font-semibold text-zinc-900 dark:text-white">Analisis Lalu Lintas PCAP Telnet</span>.
                        </p>
                        <span class="text-[11px] text-zinc-400 font-mono">22 Nov 2026, 14:00 WIB</span>
                    </div>
                </div>

                <div class="flex items-start gap-3 text-xs pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="w-2 h-2 rounded-full bg-purple-500 mt-1.5 shrink-0"></span>
                    <div class="flex-1 space-y-0.5">
                        <p class="text-zinc-800 dark:text-zinc-200">
                            <strong>Mentor Dhafin</strong> mempublikasikan challenge baru: <span class="font-semibold text-zinc-900 dark:text-white">SQLi Login Bypass v1</span> (100 PTS).
                        </p>
                        <span class="text-[11px] text-zinc-400 font-mono">22 Nov 2026, 12:45 WIB</span>
                    </div>
                </div>

                <div class="flex items-start gap-3 text-xs">
                    <span class="w-2 h-2 rounded-full bg-amber-500 mt-1.5 shrink-0"></span>
                    <div class="flex-1 space-y-0.5">
                        <p class="text-zinc-800 dark:text-zinc-200">
                            <strong>Mentor Faiq</strong> menyembunyikan (hide) challenge <span class="font-semibold text-zinc-900 dark:text-white">Buffer Overflow 32-bit Linux</span> milik Mentor Dhafin.
                        </p>
                        <span class="text-[11px] text-zinc-400 font-mono">22 Nov 2026, 10:15 WIB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

