@extends('layouts.app', ['title' => 'Dashboard Siswa'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 mb-2">
                <span>Jurusan TKJ</span> &bull; <span>Kelas XI-TKJ-1</span> &bull; <span>Angkatan 2024</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Selamat Datang, Siswa SiberLatih! 👋</h1>
            <p class="text-sm text-zinc-500 mt-1">Lanjutkan modul latihan dan selesaikan challenge CTF untuk menaikkan peringkatmu.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/siswa/challenges" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                Mulai CTF Challenge &rarr;
            </a>
            <a href="/siswa/leaderboard" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-900 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-50 dark:hover:bg-zinc-900 transition-colors">
                Cek Leaderboard
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between text-zinc-500 text-xs font-medium">
                <span>Total Poin Kamu</span>
                <span class="p-1.5 rounded-md bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">750</span>
                <span class="text-xs text-zinc-500">PTS</span>
            </div>
            <p class="mt-1 text-xs text-emerald-600 dark:text-emerald-400 font-medium">+150 pts minggu ini</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between text-zinc-500 text-xs font-medium">
                <span>Peringkat Leaderboard</span>
                <span class="p-1.5 rounded-md bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">#4</span>
                <span class="text-xs text-zinc-500">dari 120 siswa</span>
            </div>
            <p class="mt-1 text-xs text-zinc-500">Tie-breaker: solve tercepat</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between text-zinc-500 text-xs font-medium">
                <span>Challenge Terpecahkan</span>
                <span class="p-1.5 rounded-md bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">8</span>
                <span class="text-xs text-zinc-500">/ 24 Soal</span>
            </div>
            <p class="mt-1 text-xs text-zinc-500">33% Progres penyelesaian</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between text-zinc-500 text-xs font-medium">
                <span>Write-up Dievaluasi</span>
                <span class="p-1.5 rounded-md bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono tracking-tight text-zinc-900 dark:text-zinc-50">5</span>
                <span class="text-xs text-emerald-600 font-medium">Diterima</span>
            </div>
            <p class="mt-1 text-xs text-zinc-500">1 write-up menunggu review</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Challenge Terbaru & Aktif</h2>
                    <p class="text-xs text-zinc-500">Koleksi soal CTF yang baru dirilis mentor.</p>
                </div>
                <a href="/siswa/challenges" class="text-xs font-semibold text-zinc-700 hover:text-zinc-900 dark:text-zinc-300 dark:hover:text-zinc-50">Lihat Semua &rarr;</a>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between p-4 rounded-xl border border-zinc-200 bg-white shadow-sm hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-zinc-700 transition-all">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700 dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300">Web Exploitation</span>
                            <span class="inline-flex items-center rounded-md border border-zinc-200 bg-zinc-50 px-2 py-0.5 text-[11px] font-medium text-zinc-600 dark:border-zinc-800 dark:bg-zinc-800 dark:text-zinc-300">Easy</span>
                        </div>
                        <h3 class="font-semibold text-sm text-zinc-900 dark:text-zinc-50">SQLi Login Bypass v1</h3>
                        <p class="text-xs text-zinc-500">Temukan celah autentikasi pada form login aplikasi kasir internal.</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <span class="font-mono font-bold text-sm text-zinc-900 dark:text-zinc-100">100 PTS</span>
                            <div class="text-[11px] text-zinc-400">18 Solvers</div>
                        </div>
                        <a href="/siswa/challenges/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                            Kerjakan
                        </a>
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 rounded-xl border border-zinc-200 bg-white shadow-sm hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-zinc-700 transition-all">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center rounded-md border border-purple-200 bg-purple-50 px-2 py-0.5 text-[11px] font-semibold text-purple-700 dark:border-purple-900 dark:bg-purple-950/50 dark:text-purple-300">Network Forensic</span>
                            <span class="inline-flex items-center rounded-md border border-zinc-200 bg-zinc-50 px-2 py-0.5 text-[11px] font-medium text-zinc-600 dark:border-zinc-800 dark:bg-zinc-800 dark:text-zinc-300">Medium</span>
                        </div>
                        <h3 class="font-semibold text-sm text-zinc-900 dark:text-zinc-50">Analisis Lalu Lintas PCAP Telnet</h3>
                        <p class="text-xs text-zinc-500">Inspeksi paket raw pcap dan ekstrak kredensial yang bocor tanpa enkripsi.</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <span class="font-mono font-bold text-sm text-zinc-900 dark:text-zinc-100">200 PTS</span>
                            <div class="text-[11px] text-zinc-400">9 Solvers</div>
                        </div>
                        <a href="/siswa/challenges/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                            Kerjakan
                        </a>
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 rounded-xl border border-emerald-200/60 bg-emerald-50/20 dark:border-emerald-900/40 dark:bg-emerald-950/10">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700 dark:border-amber-900 dark:bg-amber-950/50 dark:text-amber-300">Cryptography</span>
                            <span class="inline-flex items-center rounded-md border border-emerald-200 bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-800 dark:border-emerald-800 dark:bg-emerald-900 dark:text-emerald-300">✓ Solved</span>
                        </div>
                        <h3 class="font-semibold text-sm text-zinc-900 dark:text-zinc-50">Caesar Shift & Base64 Nested</h3>
                        <p class="text-xs text-zinc-500">Pecahkan ciphertext berlapis dengan algoritma substitusi klasik.</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <span class="font-mono font-bold text-sm text-emerald-600 dark:text-emerald-400">+50 PTS</span>
                            <div class="text-[11px] text-zinc-400">Sudah Selesai</div>
                        </div>
                        <a href="/siswa/challenges/show" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 transition-colors">
                            Lihat Soal
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Modul Materi</h2>
                    <p class="text-xs text-zinc-500">Panduan dan video tutorial.</p>
                </div>
                <a href="/siswa/materi" class="text-xs font-semibold text-zinc-700 hover:text-zinc-900 dark:text-zinc-300 dark:hover:text-zinc-50">Semua &rarr;</a>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
                <div class="space-y-2 pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-purple-600 dark:text-purple-400">Video + Markdown</span>
                    <h4 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 hover:underline">
                        <a href="/siswa/materi/show">Pengenalan Wireshark & Filtering Paket Jaringan</a>
                    </h4>
                    <p class="text-xs text-zinc-500">Pelajari sintaks filter Wireshark `http`, `tcp.stream`, dan cara mengekstrak berkas data.</p>
                    <div class="flex items-center justify-between text-[11px] text-zinc-400 pt-1">
                        <span>Mentor: Dhafin R. (Alumni)</span>
                        <span>15 Menit</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Modul Teks</span>
                    <h4 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 hover:underline">
                        <a href="/siswa/materi/show">Dasar Web Hacking: Cookie Tampering & Session Hijacking</a>
                    </h4>
                    <p class="text-xs text-zinc-500">Memahami bagaimana cookie autentikasi disimpan di browser dan cara mengujinya.</p>
                    <div class="flex items-center justify-between text-[11px] text-zinc-400 pt-1">
                        <span>Mentor: Faiq R. (Alumni)</span>
                        <span>20 Menit</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

