@extends('layouts.app', ['title' => 'Detail Evaluasi Write-up'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <nav class="flex items-center gap-2 text-xs text-zinc-500">
        <a href="/mentor/dashboard" class="hover:text-zinc-900 dark:hover:text-zinc-100">Mentor</a>
        <span>/</span>
        <a href="/mentor/writeups" class="hover:text-zinc-900 dark:hover:text-zinc-100">Write-up</a>
        <span>/</span>
        <span class="text-zinc-900 dark:text-zinc-100 font-medium">Review Solusi Siswa</span>
    </nav>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-15: Lembar Evaluasi Solusi</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300">
                Status: Menunggu Keputusan Mentor
            </span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">
            Write-up: Analisis Lalu Lintas PCAP Telnet
        </h1>
        <div class="flex items-center gap-4 text-xs text-zinc-500 pt-1">
            <span>Siswa: <strong class="text-zinc-800 dark:text-zinc-200">Muhammad Faiq</strong> (XII-TKJ-1)</span>
            <span>&bull;</span>
            <span>Waktu Submit: 22 Nov 2026, 14:02 WIB</span>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">Uraian Metodologi Siswa</h3>
        <div class="prose prose-zinc dark:prose-invert max-w-none text-xs sm:text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed rounded-lg bg-zinc-50 dark:bg-zinc-950 p-4 border border-zinc-100 dark:border-zinc-800">
            <p><strong>Langkah 1: Membuka File PCAP</strong></p>
            <p>Saya membuka berkas <code>capture-telnet-traffic.pcap</code> dengan Wireshark. Karena Telnet berjalan pada port 23, saya menerapkan filter:</p>
            <pre class="bg-zinc-900 text-zinc-100 p-2 rounded text-xs font-mono">tcp.port == 23</pre>

            <p class="mt-3"><strong>Langkah 2: Follow TCP Stream</strong></p>
            <p>Pada paket nomor 42, saya mengklik kanan &gt; <em>Follow</em> &gt; <em>TCP Stream</em>. Seluruh pertukaran teks Telnet terlihat jelas dalam bentuk plaintext.</p>

            <p class="mt-3"><strong>Langkah 3: Mendapatkan Flag</strong></p>
            <p>Pada baris pesan login operator, tercantum baris:<br>
            <code>FLAG{t3ln3t_pl41nt3xt_l34k_d3t3ct3d}</code></p>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div>
            <h3 class="font-bold text-base text-zinc-900 dark:text-zinc-50">Keputusan & Umpan Balik Mentor</h3>
            <p class="text-xs text-zinc-500">Pilih status evaluasi dan berikan catatan ulasan yang membangun bagi siswa.</p>
        </div>

        <form action="#" method="POST" class="space-y-4">
            <div class="space-y-2">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300">Status Evaluasi *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-3 rounded-lg border border-zinc-200 hover:bg-zinc-50 dark:border-zinc-800 dark:hover:bg-zinc-800/50 cursor-pointer">
                        <input type="radio" name="status_evaluasi" value="accepted" class="text-zinc-900 focus:ring-zinc-950" checked>
                        <div>
                            <div class="text-xs font-bold text-emerald-700 dark:text-emerald-400">Diterima (Accepted)</div>
                            <div class="text-[11px] text-zinc-400">Metodologi jelas dan logis</div>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 rounded-lg border border-zinc-200 hover:bg-zinc-50 dark:border-zinc-800 dark:hover:bg-zinc-800/50 cursor-pointer">
                        <input type="radio" name="status_evaluasi" value="needs_improvement" class="text-zinc-900 focus:ring-zinc-950">
                        <div>
                            <div class="text-xs font-bold text-amber-700 dark:text-amber-400">Perlu Ditingkatkan</div>
                            <div class="text-[11px] text-zinc-400">Uraian langkah masih kurang</div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="feedback">
                    Catatan Umpan Balik Kualitatif (Wajib) *
                </label>
                <textarea id="feedback" rows="4" placeholder="Tuliskan ulasan, apresiasi, atau saran teknis agar siswa memahami konsep lebih mendalam..."
                    class="flex w-full rounded-md border border-zinc-200 bg-transparent px-3 py-2 text-xs shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="/mentor/writeups" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 transition-colors">
                    Kembali
                </a>
                <button type="button" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                    Simpan Evaluasi &rarr;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

