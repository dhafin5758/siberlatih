@extends('layouts.app', ['title' => 'Kelola Modul Materi'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-06 & FR-08: Modul Materi Pembelajaran</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Daftar Modul Materi</h1>
            <p class="text-sm text-zinc-500">Kelola artikel Markdown, embed video YouTube tutorial, dan bahan pembinaan CTF.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/mentor/materi/create" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                + Tambah Modul Baru
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="p-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">Semua Materi Terpublikasi</h3>
            <span class="text-xs text-zinc-400">Total 3 Modul</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Judul Modul</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Format</th>
                        <th class="py-3 px-4">Author Asli</th>
                        <th class="py-3 px-4">Tanggal Rilis</th>
                        <th class="py-3 px-4 text-right">Aksi Kolaborasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                            Analisis Paket Wireshark: Ekstraksi Kredensial Plaintext
                        </td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">Forensics</span></td>
                        <td class="py-3 px-4 text-zinc-500">Teks + Video YouTube</td>
                        <td class="py-3 px-4 text-zinc-500">Mentor Dhafin (Kamu)</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">12 Nov 2026</td>
                        <td class="py-3 px-4 text-right space-x-1">
                            <a href="/siswa/materi/show" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                Pratinjau
                            </a>
                            <button type="button" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                Edit
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">
                            Anatomi Kerentanan SQL Injection & Pencegahannya
                        </td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">Web</span></td>
                        <td class="py-3 px-4 text-zinc-500">Teks / Markdown</td>
                        <td class="py-3 px-4 text-zinc-500">Mentor Faiq</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">10 Nov 2026</td>
                        <td class="py-3 px-4 text-right space-x-1">
                            <a href="/siswa/materi/show" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                Pratinjau
                            </a>
                            <button type="button" class="inline-flex items-center rounded border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200">
                                Edit Kolaborasi
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

