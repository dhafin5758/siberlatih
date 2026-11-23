@extends('layouts.app', ['title' => 'Daftar Calon & Mentor'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-03 & BR-01: Verifikasi & Seleksi Mentor</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Pengelolaan Akun Mentor</h1>
            <p class="text-sm text-zinc-500">Periksa portofolio CV calon mentor, tetapkan status persetujuan, atau tolak dengan alasan wajib.</p>
        </div>
        <div class="flex items-center gap-3">
            <select class="flex h-9 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                <option value="all">Semua Status</option>
                <option value="pending" selected>Menunggu Verifikasi (2)</option>
                <option value="approved">Disetujui (Approved)</option>
                <option value="rejected">Ditolak (Rejected)</option>
            </select>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Nama Calon Mentor</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Berkas CV (PDF)</th>
                        <th class="py-3 px-4">Tanggal Daftar</th>
                        <th class="py-3 px-4">Status Akun</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 bg-amber-50/20">
                        <td class="py-3 px-4 font-bold text-zinc-900 dark:text-zinc-100">Budi Santoso, S.Kom</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950 dark:text-purple-300">Alumni 2021</span></td>
                        <td class="py-3 px-4 text-zinc-500">budi.ctf@alumni.smkn4.id</td>
                        <td class="py-3 px-4 font-mono text-[11px] text-zinc-600 dark:text-zinc-400">cv_budi_ctf_expert.pdf</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">22 Nov 2026 11:30</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-semibold bg-amber-50 text-amber-700 border border-amber-200 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300">
                                Pending Review
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="/pembina/mentor/show" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1 font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 transition-colors">
                                Periksa & Tetapkan &rarr;
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Muhammad Dhafin</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950 dark:text-purple-300">Alumni 2022</span></td>
                        <td class="py-3 px-4 text-zinc-500">dhafin@alumni.smkn4.id</td>
                        <td class="py-3 px-4 font-mono text-[11px] text-zinc-600 dark:text-zinc-400">portofolio_dhafin.pdf</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">15 Nov 2026</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                                Disetujui (Approved)
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="/pembina/mentor/show" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-3 py-1 font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200">
                                Detail
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40 bg-zinc-50/40">
                        <td class="py-3 px-4 font-semibold text-zinc-500">Andi Hermansyah</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">Eksternal</span></td>
                        <td class="py-3 px-4 text-zinc-500">andi@gmail.com</td>
                        <td class="py-3 px-4 font-mono text-[11px] text-zinc-400">cv_andi_draft.pdf</td>
                        <td class="py-3 px-4 text-zinc-400 font-mono">18 Nov 2026</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded font-semibold bg-red-50 text-red-700 border border-red-200 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                                Ditolak (Perlu Revisi)
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="/pembina/mentor/show" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-3 py-1 font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200">
                                Cek Catatan
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

