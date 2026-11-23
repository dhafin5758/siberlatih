@extends('layouts.app', ['title' => 'Baca Modul Materi'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-8">
    <nav class="flex items-center gap-2 text-xs text-zinc-500">
        <a href="/siswa/dashboard" class="hover:text-zinc-900 dark:hover:text-zinc-100">Dashboard</a>
        <span>/</span>
        <a href="/siswa/materi" class="hover:text-zinc-900 dark:hover:text-zinc-100">Materi</a>
        <span>/</span>
        <span class="text-zinc-900 dark:text-zinc-100 font-medium">Analisis Paket Wireshark</span>
    </nav>

    <div class="space-y-3 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center rounded-md border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:border-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                Network Forensic
            </span>
            <span class="text-xs text-zinc-400">&bull; Dipublikasikan 12 Nov 2026</span>
        </div>
        <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-zinc-50">
            Analisis Paket Wireshark: Ekstraksi Kredensial Plaintext
        </h1>
        <div class="flex items-center gap-3 text-xs text-zinc-500">
            <span>Dibuat oleh: <strong class="text-zinc-700 dark:text-zinc-300">Muhammad Dhafin (Mentor Alumni)</strong></span>
            <span>&bull;</span>
            <span>Estimasi Belajar: 15 Menit</span>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 overflow-hidden bg-black shadow-sm dark:border-zinc-800">
        <div class="aspect-video w-full">
            <iframe class="w-full h-full"
                src="https://www.youtube.com/embed/eNHctKMcAuY"
                title="Tutorial Pembinaan CTF SiberLatih"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen>
            </iframe>
        </div>
    </div>

    <div class="prose prose-zinc dark:prose-invert max-w-none space-y-4 text-sm leading-relaxed text-zinc-700 dark:text-zinc-300">
        <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-100">1. Pengantar Protokol Tanpa Enkripsi</h2>
        <p>
            Protokol jaringan lama seperti <code>HTTP</code>, <code>Telnet</code>, dan <code>FTP</code> mengirimkan data dalam format *plaintext* (teks biasa). Siapa saja yang berada dalam satu collision domain atau memiliki akses sniffing pcap dapat melihat informasi sensitif seperti nama pengguna dan kata sandi.
        </p>

        <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-100">2. Filter Sintaks Wireshark yang Berguna</h2>
        <p>Gunakan ekspresi tampilan berikut di kotak filter Wireshark:</p>
        <div class="rounded-lg bg-zinc-900 text-zinc-100 p-4 font-mono text-xs overflow-x-auto space-y-1">
            <div class="text-zinc-400"># Filter hanya lalu lintas HTTP request method POST:</div>
            <div>http.request.method == "POST"</div>
            <div class="text-zinc-400 mt-2"># Filter berdasarkan port Telnet:</div>
            <div>tcp.port == 23</div>
            <div class="text-zinc-400 mt-2"># Mengikuti aliran percakapan TCP lengkap:</div>
            <div>Klik Kanan Paket &gt; Follow &gt; TCP Stream</div>
        </div>

        <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-100">3. Menemukan Format Flag</h2>
        <p>
            Dalam kompetisi CTF, flag biasanya memiliki format khusus seperti <code>FLAG{...}</code>. Anda dapat mencari string tersebut secara langsung dengan menekan <code>Ctrl + F</code>, memilih opsi *String*, dan memilih *Packet details*.
        </p>
    </div>

    <div class="p-6 rounded-xl border border-zinc-200 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h4 class="font-semibold text-sm text-zinc-900 dark:text-zinc-50">Siap Menguji Pemahaman Anda?</h4>
            <p class="text-xs text-zinc-500">Materi ini terhubung langsung dengan challenge latihan CTF.</p>
        </div>
        <a href="/siswa/challenges/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-xs font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
            Kerjakan Challenge Terkait &rarr;
        </a>
    </div>
</div>
@endsection

