@extends('layouts.app', ['title' => 'Buat Challenge CTF Baru'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <nav class="flex items-center gap-2 text-xs text-zinc-500">
        <a href="/mentor/dashboard" class="hover:text-zinc-900 dark:hover:text-zinc-100">Mentor</a>
        <span>/</span>
        <a href="/mentor/challenges" class="hover:text-zinc-900 dark:hover:text-zinc-100">Challenge</a>
        <span>/</span>
        <span class="text-zinc-900 dark:text-zinc-100 font-medium">Buat Baru</span>
    </nav>

    <div class="space-y-1 pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-07: Atribut Challenge CTF</span>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Tambah Challenge CTF Baru</h1>
        <p class="text-sm text-zinc-500">Isi formulir pembuatan soal CTF, tentukan format flag exact-match, dan tautkan materi terkait.</p>
    </div>

    <form action="#" method="POST" enctype="multipart/form-data" class="space-y-6">
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
            <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">1. Informasi Umum Challenge</h3>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="title">Judul Challenge *</label>
                <input type="text" id="title" name="title" placeholder="contoh: Bypass Authentication SQLi Level 1" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="category_id">Kategori Soal *</label>
                    <select id="category_id" name="category_id" 
                        class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                        <option value="" disabled selected>Pilih Kategori</option>
                        <option value="1">Web Exploitation</option>
                        <option value="2">Cryptography</option>
                        <option value="3">Network & Digital Forensics</option>
                        <option value="4">Reverse Engineering</option>
                        <option value="5">Binary Exploitation / Misc</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="points">Bobot Poin Statis *</label>
                    <input type="number" id="points" name="points" placeholder="contoh: 100 atau 250" 
                        class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 font-mono text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="materi_id">Tautkan ke Materi Pembelajaran (Opsional)</label>
                <select id="materi_id" name="materi_id" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                    <option value="">Tidak ditautkan</option>
                    <option value="1">Analisis Paket Wireshark: Ekstraksi Kredensial Plaintext</option>
                    <option value="2">Anatomi Kerentanan SQL Injection & Pencegahannya</option>
                </select>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
            <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">2. Deskripsi & Kunci Flag</h3>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="description">Deskripsi Soal & Petunjuk (Markdown Support) *</label>
                <textarea id="description" rows="5" placeholder="Tuliskan latar belakang masalah, petunjuk pengerjaan soal, atau hint..."
                    class="flex w-full rounded-md border border-zinc-200 bg-transparent px-3 py-2 font-mono text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500"></textarea>
            </div>

            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="flag">Flag Jawaban Unik (Exact-Match Case-Sensitive) *</label>
                    <span class="text-[11px] text-zinc-400">Contoh format: FLAG{...}</span>
                </div>
                <input type="text" id="flag" name="flag" placeholder="FLAG{siberlatih_ctf_s3cr3t_fl4g}" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 font-mono text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500">
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
            <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">3. Lampiran Berkas & URL Sasaran</h3>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="attachment">
                    Berkas Lampiran Soal (ZIP / PCAP / File Biner)
                </label>
                <input type="file" id="attachment" name="attachment" 
                    class="flex w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1.5 text-xs shadow-sm file:mr-3 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-900 file:text-white dark:border-zinc-800 dark:file:bg-zinc-50 dark:file:text-zinc-900">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="external_url">Tautan Sasaran Eksternal (Instance CTF)</label>
                <input type="url" id="external_url" name="external_url" placeholder="http://10.10.10.5:8000" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 font-mono text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="/mentor/challenges" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 transition-colors">
                Batal
            </a>
            <button type="button" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                Publikasikan Challenge
            </button>
        </div>
    </form>
</div>
@endsection

