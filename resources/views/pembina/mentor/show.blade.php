@extends('layouts.app', ['title' => 'Verifikasi Calon Mentor'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <nav class="flex items-center gap-2 text-xs text-zinc-500">
        <a href="/pembina/dashboard" class="hover:text-zinc-900 dark:hover:text-zinc-100">Pembina</a>
        <span>/</span>
        <a href="/pembina/mentor" class="hover:text-zinc-900 dark:hover:text-zinc-100">Mentor</a>
        <span>/</span>
        <span class="text-zinc-900 dark:text-zinc-100 font-medium">Verifikasi Berkas</span>
    </nav>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-03 & AC-02/AC-04: Seleksi Portofolio Calon Mentor</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300">
                Menunggu Keputusan Pembina
            </span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
            <div>
                <span class="text-xs text-zinc-400">Nama Calon Mentor</span>
                <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-50">Budi Santoso, S.Kom</h2>
            </div>
            <div>
                <span class="text-xs text-zinc-400">Kategori Mentor</span>
                <p class="text-sm font-semibold text-purple-700 dark:text-purple-300">Alumni SMKN 4 (Angkatan 2021)</p>
            </div>
            <div>
                <span class="text-xs text-zinc-400">Kontak Email</span>
                <p class="text-sm font-mono text-zinc-800 dark:text-zinc-200">budi.ctf@alumni.smkn4.id</p>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">Berkas Lampiran CV & Portofolio (PDF)</h3>
                <p class="text-xs text-zinc-500">Pastikan calon memiliki rekam jejak kompetisi CTF atau sertifikasi yang relevan.</p>
            </div>
            <a href="#" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-zinc-200 text-xs font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:text-zinc-300">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh PDF Asli
            </a>
        </div>

        <div class="rounded-lg border-2 border-dashed border-zinc-200 p-8 text-center bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 space-y-2">
            <div class="w-12 h-12 mx-auto rounded-lg bg-red-100 text-red-600 dark:bg-red-950/60 dark:text-red-400 flex items-center justify-center font-bold text-sm">
                PDF
            </div>
            <div class="font-semibold text-sm text-zinc-900 dark:text-zinc-100">cv_budi_ctf_expert.pdf</div>
            <p class="text-xs text-zinc-500 max-w-md mx-auto">
                Memuat riwayat: Juara 2 CTF Nasional CyberJawarah 2024, Sertifikasi CompTIA Security+, Pengalaman Lab Web Penetration Testing.
            </p>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div>
            <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">Keputusan Seleksi Pembina</h3>
            <p class="text-xs text-zinc-500">Pilih tindakan verifikasi di bawah ini.</p>
        </div>

        <form action="#" method="POST" class="space-y-4">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="alasan_penolakan">
                        Catatan Alasan Penolakan <span class="text-red-500">* (Wajib diisi bila status Ditolak)</span>
                    </label>
                    <span class="text-[11px] text-zinc-400">Akan tampil di dashboard calon mentor (FR-04)</span>
                </div>
                <textarea id="alasan_penolakan" rows="3" placeholder="Tuliskan catatan alasan jika berkas belum memenuhi kualifikasi..."
                    class="flex w-full rounded-md border border-zinc-200 bg-transparent px-3 py-2 text-xs shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500"></textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                <a href="/pembina/mentor" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-xs font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 transition-colors">
                    &larr; Kembali ke Daftar
                </a>
                <div class="flex items-center gap-3">
                    <button type="button" class="inline-flex items-center justify-center rounded-md border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-700 shadow-sm hover:bg-red-100 dark:border-red-900 dark:bg-red-950/50 dark:text-red-300 transition-colors">
                        ✕ Tolak (Wajib Catatan Alasan)
                    </button>
                    <button type="button" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-5 py-2 text-xs font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                        ✓ Setujui Menjadi Mentor (Approved)
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

