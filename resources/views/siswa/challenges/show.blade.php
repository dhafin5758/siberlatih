@extends('layouts.app', ['title' => 'Detail CTF Challenge'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <nav class="flex items-center gap-2 text-xs text-zinc-500">
        <a href="/siswa/dashboard" class="hover:text-zinc-900 dark:hover:text-zinc-100">Dashboard</a>
        <span>/</span>
        <a href="/siswa/challenges" class="hover:text-zinc-900 dark:hover:text-zinc-100">Challenges</a>
        <span>/</span>
        <span class="text-zinc-900 dark:text-zinc-100 font-medium">Analisis Lalu Lintas PCAP Telnet</span>
    </nav>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center rounded-md border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:border-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                    Network Forensic
                </span>
                <span class="inline-flex items-center rounded-md border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-600 dark:border-zinc-800 dark:bg-zinc-800 dark:text-zinc-300">
                    Bobot: Medium
                </span>
                <span class="text-xs text-zinc-400">Author: Mentor Dhafin R.</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-3 py-1 rounded-lg bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 font-mono font-bold text-sm">
                    200 PTS
                </div>
            </div>
        </div>

        <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900 dark:text-zinc-50">
            Analisis Lalu Lintas PCAP Telnet
        </h1>

        <div class="prose prose-zinc dark:prose-invert max-w-none text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed border-t border-b border-zinc-100 py-4 dark:border-zinc-800">
            <p>
                Sistem monitoring kami mendeteksi aktivitas mencurigakan pada server administrasi jaringan. Operator jaringan diduga menggunakan protokol <code>Telnet</code> tanpa enkripsi untuk mengirimkan kode otorisasi rahasia.
            </p>
            <p>
                Unduh berkas capture lalu lintas jaringan di bawah ini, analisa paket data menggunakan Wireshark atau Tshark, dan temukan format flag yang dikirimkan oleh administrator.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
            <a href="#" class="flex items-center gap-3 p-3 rounded-lg border border-zinc-200 bg-zinc-50/60 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950/50 dark:hover:bg-zinc-800 transition-colors">
                <div class="w-9 h-9 rounded-md bg-zinc-200 dark:bg-zinc-800 flex items-center justify-center text-zinc-600 dark:text-zinc-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-xs text-zinc-900 dark:text-zinc-100">Unduh Lampiran Soal</div>
                    <div class="text-[11px] text-zinc-500 font-mono">capture-telnet-traffic.pcap (2.4 MB)</div>
                </div>
            </a>

            <a href="http://ctf-target.smkn4.id:8000" target="_blank" class="flex items-center gap-3 p-3 rounded-lg border border-zinc-200 bg-zinc-50/60 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950/50 dark:hover:bg-zinc-800 transition-colors">
                <div class="w-9 h-9 rounded-md bg-zinc-200 dark:bg-zinc-800 flex items-center justify-center text-zinc-600 dark:text-zinc-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-xs text-zinc-900 dark:text-zinc-100">Tautan Sasaran (Opsional)</div>
                    <div class="text-[11px] text-zinc-500 font-mono">http://ctf-target.smkn4.id:8000</div>
                </div>
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div>
            <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-800 dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300 mb-1">
                FR-11 & FR-12: Flag Submission
            </span>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-50">Kirim Flag Jawaban</h2>
            <p class="text-xs text-zinc-500">Format flag bersifat case-sensitive dan exact match (contoh: <code>FLAG{c0d3_fl4g_h3r3}</code>).</p>
        </div>

        <div class="rounded-md border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300 flex items-start gap-2">
            <svg class="w-4 h-4 mt-0.5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                <strong>Perlindungan Brute-force (BR-03):</strong> Maksimal 10 percobaan per menit. Jika melanggar, sistem akan mengembalikan status 429 Too Many Requests.
            </div>
        </div>

        <form action="#" method="POST" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="flag" placeholder="FLAG{isi_flag_di_sini}" 
                    class="flex h-10 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 font-mono text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500">
            </div>
            <button type="button" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                Kirim Flag
            </button>
        </form>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <span class="inline-flex items-center rounded-full border border-purple-200 bg-purple-50 px-2 py-0.5 text-[10px] font-semibold text-purple-800 dark:border-purple-900 dark:bg-purple-950/50 dark:text-purple-300 mb-1">
                    FR-14, FR-15 & BR-04: Solusi Write-up
                </span>
                <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-50">Pengiriman Write-up Siswa</h2>
                <p class="text-xs text-zinc-500">Dokumentasikan langkah penyelesaian Anda untuk direview oleh Mentor.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                Wajib Solved Dahulu
            </span>
        </div>

        <div class="rounded-md border border-zinc-200 bg-zinc-50 p-3 text-xs text-zinc-600 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-400">
            <strong>Aturan Pengiriman (BR-04):</strong> Pengiriman write-up bersifat <strong>final (1 kali)</strong>. Anda tidak dapat mengedit atau mengirimkan ulang setelah tombol kirim ditekan.
        </div>

        <div class="space-y-2">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300">Uraian Solusi / Metodologi (Markdown)</label>
            <textarea rows="6" placeholder="Tuliskan metodologi, perintah terminal/tools yang digunakan, dan analisa Anda dalam format Markdown..."
                class="flex w-full rounded-md border border-zinc-200 bg-transparent px-3 py-2 text-sm shadow-sm transition-colors font-mono placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500"></textarea>
        </div>

        <button type="button" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
            Kirim Write-up (Final)
        </button>

        <div class="mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-800 space-y-2">
            <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-500">Hasil Evaluasi Mentor (Pratinjau)</h4>
            <div class="p-4 rounded-lg border border-emerald-200 bg-emerald-50/50 dark:border-emerald-900/60 dark:bg-emerald-950/20 space-y-1">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-semibold text-emerald-800 dark:text-emerald-300">Status: Diterima (Accepted)</span>
                    <span class="text-zinc-400">Direview oleh Mentor Faiq</span>
                </div>
                <p class="text-xs text-zinc-700 dark:text-zinc-300">
                    "Penjelasan langkah analisis paket Wireshark sangat runtut dan detail. Penggunaan sintaks filter tepat sasaran."
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

