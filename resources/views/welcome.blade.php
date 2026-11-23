@extends('layouts.app', ['title' => 'Beranda'])

@section('content')
<div class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20 text-center space-y-6">
        <div class="inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white px-3 py-1 text-xs font-semibold text-zinc-800 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Platform Resmi SMKN 4 Bandung &bull; Jurusan TKJ & RPL
        </div>

        <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-zinc-900 dark:text-zinc-50 max-w-4xl mx-auto leading-tight">
            Asah Keterampilan Cyber Security & CTF Bersama <span class="underline decoration-emerald-500 decoration-wavy underline-offset-8">SiberLatih</span>
        </h1>

        <p class="max-w-2xl mx-auto text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
            Wadah pembinaan intensif, latihan Capture The Flag (CTF) berbasis flag unik, modul pembelajaran interaktif, serta bimbingan langsung dari mentor alumni SMKN 4 Bandung.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <a href="/auth/register-siswa" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                Daftar Sebagai Siswa &rarr;
            </a>
            <a href="/auth/register-mentor" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-5 py-2.5 text-sm font-medium text-zinc-900 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-50 dark:hover:bg-zinc-900 transition-colors">
                Gabung Jadi Mentor
            </a>
            <a href="/siswa/dashboard" class="inline-flex items-center justify-center rounded-md border border-emerald-300 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 transition-colors">
                Pratinjau Dashboard Siswa
            </a>
            <a href="/mentor/dashboard" class="inline-flex items-center justify-center rounded-md border border-purple-300 bg-purple-50 px-4 py-2.5 text-xs font-semibold text-purple-800 hover:bg-purple-100 dark:border-purple-800 dark:bg-purple-950/60 dark:text-purple-300 transition-colors">
                Pratinjau Portal Mentor
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 border-t border-zinc-200 dark:border-zinc-800">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">Latihan CTF Berbobot</h3>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Kategori tantangan lengkap: Web Exploitation, Network Forensics, Cryptography, hingga Reverse Engineering dengan sistem scoring terpercaya.
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-3">
                <div class="w-10 h-10 rounded-lg bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">Modul Terstruktur & Video</h3>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Materi panduan step-by-step dalam format Markdown disertai integrasi video YouTube penjelasan langsung dari mentor alumni berprestasi.
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">Leaderboard & Review Write-up</h3>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Sistem peringkat real-time dengan tie-breaker solve tercepat, serta evaluasi kualitatif atas write-up solusi yang kamu buat.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
