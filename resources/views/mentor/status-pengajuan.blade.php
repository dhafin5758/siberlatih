@extends('layouts.auth', ['title' => 'Status Pendaftaran Mentor'])

@section('content')
<div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-5">
    <div>
        <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-800 dark:border-red-900 dark:bg-red-950/50 dark:text-red-300 mb-2">
            FR-04: Status Pengajuan Calon Mentor
        </span>
        <h1 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Status: Perlu Revisi Berkas</h1>
        <p class="text-xs text-zinc-500 mt-1">Pengajuan pendaftaran mentor Anda telah diperiksa oleh Pembina.</p>
    </div>

    <div class="rounded-lg border border-red-200 bg-red-50/70 p-4 dark:border-red-900/60 dark:bg-red-950/30 space-y-2">
        <div class="flex items-center gap-2 text-xs font-bold text-red-800 dark:text-red-300">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Catatan Alasan Penolakan dari Pembina:
        </div>
        <p class="text-xs text-red-700 dark:text-red-300 leading-relaxed pl-6">
            "Berkas CV yang diunggah belum memuat riwayat kompetisi CTF atau sertifikasi keamanan jaringan yang relevan. Mohon lampirkan portofolio pengerjaan lab CTF (TryHackMe/HackTheBox) atau sertifikat kompetensi terkait."
        </p>
    </div>

    <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4 pt-2">
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="revisi_cv">
                Unggah Berkas CV / Portofolio Revisi (PDF, Maks. 5MB)
            </label>
            <input type="file" id="revisi_cv" name="revisi_cv" accept=".pdf" 
                class="flex w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1.5 text-xs shadow-sm file:mr-3 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-900 file:text-white dark:border-zinc-800 dark:file:bg-zinc-50 dark:file:text-zinc-900">
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="catatan_revisi">
                Catatan Pengajuan Ulang untuk Pembina (Opsional)
            </label>
            <textarea id="catatan_revisi" rows="3" placeholder="Tuliskan keterangan perbaikan berkas..."
                class="flex w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1.5 text-xs shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500"></textarea>
        </div>

        <button type="button" class="w-full inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
            Kirim Ulang Berkas Revisi (Re-Submit) &rarr;
        </button>
    </form>

    <div class="pt-2 text-center text-xs text-zinc-400">
        Setelah dikirim ulang, status Anda akan berubah kembali menjadi <em>Pending Review</em>.
    </div>
</div>
@endsection

