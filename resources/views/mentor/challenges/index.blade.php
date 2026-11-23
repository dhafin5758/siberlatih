@extends('layouts.app', ['title' => 'Kelola Challenge CTF'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-500 mb-1">
                <span>FR-07, FR-08 & BR-06: Manajemen Challenge & Kolaborasi Mentor</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Kelola Challenge CTF</h1>
            <p class="text-sm text-zinc-500">Buat soal baru, edit petunjuk kolaborasi, atau sembunyikan soal tanpa menghapus data pengerjaan.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/mentor/challenges/create" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                + Buat Challenge Baru
            </a>
        </div>
    </div>

    <div class="rounded-lg border border-purple-200 bg-purple-50/60 p-4 text-xs text-purple-900 dark:border-purple-900/60 dark:bg-purple-950/20 dark:text-purple-300 flex items-start gap-3">
        <svg class="w-4 h-4 mt-0.5 shrink-0 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <strong>Aturan Kolaborasi & Penghapusan (BR-06):</strong> Challenge yang dibuat tidak dapat dihapus permanen untuk menjaga keabsahan poin dan riwayat submission siswa. Mentor dapat mengedit deskripsi/petunjuk dan menyembunyikan (<em>Hide/Unhide</em>) soal siapapun dengan identitas author asli tetap dipertahankan.
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="p-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">Daftar Semua Challenge</h3>
            <span class="text-xs text-zinc-400">Menampilkan 3 soal aktif</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Judul Soal</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Poin</th>
                        <th class="py-3 px-4">Author Asli</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Solvers</th>
                        <th class="py-3 px-4 text-right">Aksi Kolaborasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                            SQLi Login Bypass v1
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">Web</span>
                        </td>
                        <td class="py-3 px-4 font-mono font-bold">100 PTS</td>
                        <td class="py-3 px-4 text-zinc-500">Mentor Dhafin (Kamu)</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Dipublikasikan
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center font-mono">18 Siswa</td>
                        <td class="py-3 px-4 text-right space-x-1">
                            <button type="button" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                Edit Petunjuk
                            </button>
                            <button type="button" class="inline-flex items-center rounded border border-amber-200 bg-amber-50 px-2 py-1 text-[11px] font-medium text-amber-700 hover:bg-amber-100 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300">
                                Sembunyikan (Hide)
                            </button>
                        </td>
                    </tr>

                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                            Analisis Lalu Lintas PCAP Telnet
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">Forensics</span>
                        </td>
                        <td class="py-3 px-4 font-mono font-bold">200 PTS</td>
                        <td class="py-3 px-4 text-zinc-500">Mentor Faiq (Author Asli)</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Dipublikasikan
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center font-mono">9 Siswa</td>
                        <td class="py-3 px-4 text-right space-x-1">
                            <button type="button" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                Edit Petunjuk
                            </button>
                            <button type="button" class="inline-flex items-center rounded border border-amber-200 bg-amber-50 px-2 py-1 text-[11px] font-medium text-amber-700 hover:bg-amber-100 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300">
                                Sembunyikan (Hide)
                            </button>
                        </td>
                    </tr>

                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 bg-zinc-50/40 dark:bg-zinc-950/20">
                        <td class="py-3 px-4 font-semibold text-zinc-500 line-through">
                            Buffer Overflow 32-bit Linux
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-medium bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">Binary</span>
                        </td>
                        <td class="py-3 px-4 font-mono text-zinc-400">300 PTS</td>
                        <td class="py-3 px-4 text-zinc-400">Mentor Dhafin (Kamu)</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded font-medium bg-zinc-100 text-zinc-600 border border-zinc-200 dark:border-zinc-800 dark:bg-zinc-800 dark:text-zinc-400">
                                Sembunyi (Hidden)
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center font-mono text-zinc-400">2 Siswa</td>
                        <td class="py-3 px-4 text-right space-x-1">
                            <button type="button" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                Edit Petunjuk
                            </button>
                            <button type="button" class="inline-flex items-center rounded border border-emerald-200 bg-emerald-50 px-2 py-1 text-[11px] font-medium text-emerald-700 hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                Tampilkan (Unhide)
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

