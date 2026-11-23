@extends('layouts.app', ['title' => 'Modul Materi Pembelajaran'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-09: Modul Materi Siswa</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Materi Pembinaan CTF</h1>
            <p class="text-sm text-zinc-500">Pelajari konsep dasar keamanan siber, write-up teoritis, dan video tutorial dari mentor alumni.</p>
        </div>
        <div class="flex items-center gap-2">
            <input type="text" placeholder="Cari judul materi..." 
                class="flex h-9 w-64 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:placeholder:text-zinc-500">
        </div>
    </div>

    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        <button class="px-3 py-1.5 rounded-full font-semibold bg-zinc-900 text-white dark:bg-zinc-50 dark:text-zinc-900">Semua Modul</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Web Exploitation</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Cryptography</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Forensics & Network</button>
        <button class="px-3 py-1.5 rounded-full font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">Reverse Engineering</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden flex flex-col justify-between dark:border-zinc-800 dark:bg-zinc-900">
            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center rounded-md border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-medium text-purple-700 dark:border-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                        Forensic
                    </span>
                    <span class="text-[11px] text-zinc-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        YouTube Embed
                    </span>
                </div>
                <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50 leading-snug">
                    <a href="/siswa/materi/show" class="hover:underline">Analisis Paket Wireshark: Ekstraksi Kredensial Plaintext</a>
                </h3>
                <p class="text-xs text-zinc-500 line-clamp-3">
                    Panduan lengkap step-by-step menggunakan Wireshark untuk menganalisis capture traffic HTTP, FTP, dan Telnet guna menemukan password tersembunyi.
                </p>
            </div>
            <div class="px-5 py-3 border-t border-zinc-100 bg-zinc-50/50 flex items-center justify-between text-xs dark:border-zinc-800 dark:bg-zinc-950/40">
                <span class="text-zinc-500">Author: Mentor Dhafin</span>
                <a href="/siswa/materi/show" class="font-semibold text-zinc-900 hover:text-emerald-600 dark:text-zinc-100">Buka Materi &rarr;</a>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden flex flex-col justify-between dark:border-zinc-800 dark:bg-zinc-900">
            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:border-blue-800 dark:bg-blue-950/50 dark:text-blue-300">
                        Web Exploitation
                    </span>
                    <span class="text-[11px] text-zinc-400">Modul Teks / Markdown</span>
                </div>
                <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50 leading-snug">
                    <a href="/siswa/materi/show" class="hover:underline">Anatomi Kerentanan SQL Injection & Pencegahannya</a>
                </h3>
                <p class="text-xs text-zinc-500 line-clamp-3">
                    Memahami logika boolean-based, union-based SQL injection pada aplikasi PHP Laravel dan bagaimana ORM PDO melindunginya.
                </p>
            </div>
            <div class="px-5 py-3 border-t border-zinc-100 bg-zinc-50/50 flex items-center justify-between text-xs dark:border-zinc-800 dark:bg-zinc-950/40">
                <span class="text-zinc-500">Author: Mentor Faiq</span>
                <a href="/siswa/materi/show" class="font-semibold text-zinc-900 hover:text-emerald-600 dark:text-zinc-100">Buka Materi &rarr;</a>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden flex flex-col justify-between dark:border-zinc-800 dark:bg-zinc-900">
            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center rounded-md border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700 dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                        Cryptography
                    </span>
                    <span class="text-[11px] text-zinc-400">Modul Teks + Video</span>
                </div>
                <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50 leading-snug">
                    <a href="/siswa/materi/show" class="hover:underline">Eksplorasi Algoritma Simetris: Dasar Enkripsi AES & RSA</a>
                </h3>
                <p class="text-xs text-zinc-500 line-clamp-3">
                    Belajar cara kerja private key, public key, dan memecahkan challenge crypto sederhana menggunakan tool CyberChef dan Python.
                </p>
            </div>
            <div class="px-5 py-3 border-t border-zinc-100 bg-zinc-50/50 flex items-center justify-between text-xs dark:border-zinc-800 dark:bg-zinc-950/40">
                <span class="text-zinc-500">Author: Mentor Dzia</span>
                <a href="/siswa/materi/show" class="font-semibold text-zinc-900 hover:text-emerald-600 dark:text-zinc-100">Buka Materi &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection

