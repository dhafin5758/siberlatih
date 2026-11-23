@extends('layouts.app', ['title' => 'Katalog CTF Challenge'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-10: Katalog Soal CTF</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Daftar Challenge Aktif</h1>
            <p class="text-sm text-zinc-500">Pilih soal berdasarkan kategori, temukan flag tersembunyi, dan kumpulkan poin.</p>
        </div>
        <div class="flex items-center gap-3">
            <input type="text" placeholder="Cari nama challenge..." 
                class="flex h-9 w-60 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:placeholder:text-zinc-500">
            <select class="flex h-9 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                <option value="all">Semua Status</option>
                <option value="unsolved">Belum Selesai</option>
                <option value="solved">Sudah Solved</option>
            </select>
        </div>
    </div>

    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        <button class="px-3 py-1.5 rounded-full font-semibold bg-zinc-900 text-white dark:bg-zinc-50 dark:text-zinc-900">Semua (24)</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Web Exploitation (8)</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Cryptography (6)</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Forensics (5)</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Reverse Engineering (3)</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Binary / Misc (2)</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-zinc-700 flex flex-col justify-between transition-all">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300">
                        Web Exploitation
                    </span>
                    <span class="font-mono font-bold text-sm text-zinc-900 dark:text-zinc-100">100 PTS</span>
                </div>
                <div>
                    <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">
                        <a href="/siswa/challenges/show" class="hover:underline">SQLi Login Bypass v1</a>
                    </h3>
                    <p class="text-xs text-zinc-500 mt-1 line-clamp-2">
                        Bypass form login admin portal internal menggunakan teknik SQL Injection klasik pada parameter username.
                    </p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between text-xs">
                <span class="text-zinc-400">18 Siswa Selesai</span>
                <a href="/siswa/challenges/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1.5 font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                    Kerjakan &rarr;
                </a>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-zinc-700 flex flex-col justify-between transition-all">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center rounded-md border border-purple-200 bg-purple-50 px-2 py-0.5 text-xs font-semibold text-purple-700 dark:border-purple-900 dark:bg-purple-950/50 dark:text-purple-300">
                        Forensic
                    </span>
                    <span class="font-mono font-bold text-sm text-zinc-900 dark:text-zinc-100">200 PTS</span>
                </div>
                <div>
                    <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">
                        <a href="/siswa/challenges/show" class="hover:underline">Analisis Lalu Lintas PCAP Telnet</a>
                    </h3>
                    <p class="text-xs text-zinc-500 mt-1 line-clamp-2">
                        Telah terjadi kebocoran kredensial router. Temukan flag yang terkirim pada sesi telnet di berkas capture lampiran.
                    </p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between text-xs">
                <span class="text-zinc-400">9 Siswa Selesai</span>
                <a href="/siswa/challenges/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1.5 font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                    Kerjakan &rarr;
                </a>
            </div>
        </div>

        <div class="rounded-xl border border-emerald-300/80 bg-emerald-50/20 p-5 shadow-sm dark:border-emerald-900/50 dark:bg-emerald-950/10 flex flex-col justify-between">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 dark:border-amber-900 dark:bg-amber-950/50 dark:text-amber-300">
                        Cryptography
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-md border border-emerald-200 bg-emerald-100 px-2 py-0.5 text-xs font-bold text-emerald-800 dark:border-emerald-800 dark:bg-emerald-900 dark:text-emerald-300">
                        ✓ Solved
                    </span>
                </div>
                <div>
                    <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">
                        <a href="/siswa/challenges/show" class="hover:underline">Caesar Shift & Base64 Nested</a>
                    </h3>
                    <p class="text-xs text-zinc-500 mt-1 line-clamp-2">
                        Ciphertext berlapis kombinasi Caesar cipher dan encoding Base64.
                    </p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-emerald-200/50 dark:border-emerald-900/30 flex items-center justify-between text-xs">
                <span class="font-mono text-emerald-700 dark:text-emerald-400 font-bold">+50 PTS Didapatkan</span>
                <a href="/siswa/challenges/show" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-3 py-1.5 font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200 transition-colors">
                    Detail / Write-up &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

