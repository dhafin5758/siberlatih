@extends('layouts.app', ['title' => 'Activity Log Sistem'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-16: Audit Trail & Activity Log</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Log Aktivitas Sistem</h1>
            <p class="text-sm text-zinc-500">Catatan riwayat seluruh aksi penting: persetujuan mentor, rilis challenge, sembunyikan soal, submit flag, dan review write-up.</p>
        </div>
        <div class="flex items-center gap-3">
            <select class="flex h-9 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                <option value="all">Semua Jenis Aksi</option>
                <option value="mentor_approval">Persetujuan Mentor</option>
                <option value="challenge_published">Publikasi Challenge</option>
                <option value="challenge_hidden">Sembunyikan Challenge (Hide)</option>
                <option value="flag_solve">Flag Berhasil Diselesaikan</option>
                <option value="writeup_reviewed">Evaluasi Write-up</option>
            </select>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Waktu Kejadian</th>
                        <th class="py-3 px-4">Aktor / Pelaku</th>
                        <th class="py-3 px-4">Peran (Role)</th>
                        <th class="py-3 px-4">Tipe Aksi</th>
                        <th class="py-3 px-4">Rincian & Target Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 font-sans">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 text-zinc-400 font-mono text-[11px]">22 Nov 2026 14:00:15</td>
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Muhammad Faiq</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Siswa (TKJ)</span></td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                Submit Flag Benar
                            </span>
                        </td>
                        <td class="py-3 px-4 text-zinc-700 dark:text-zinc-300">
                            Menyelesaikan challenge <strong class="text-zinc-900 dark:text-white">Analisis Lalu Lintas PCAP Telnet</strong> (+200 PTS).
                        </td>
                    </tr>

                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 text-zinc-400 font-mono text-[11px]">22 Nov 2026 13:30:20</td>
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Mentor Dhafin</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950 dark:text-purple-300">Mentor</span></td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700">
                                Review Write-up
                            </span>
                        </td>
                        <td class="py-3 px-4 text-zinc-700 dark:text-zinc-300">
                            Menerima (Accepted) write-up siswa <strong>Fadhil Ramadhan</strong> pada challenge <strong>Caesar Shift</strong>.
                        </td>
                    </tr>

                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 text-zinc-400 font-mono text-[11px]">22 Nov 2026 10:15:00</td>
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Mentor Faiq</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950 dark:text-purple-300">Mentor</span></td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700">
                                Sembunyikan Soal (Hide)
                            </span>
                        </td>
                        <td class="py-3 px-4 text-zinc-700 dark:text-zinc-300">
                            Menyembunyikan challenge <strong class="text-zinc-900 dark:text-white">Buffer Overflow 32-bit Linux</strong> (Author asli: Mentor Dhafin).
                        </td>
                    </tr>

                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 text-zinc-400 font-mono text-[11px]">15 Nov 2026 09:00:00</td>
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Drs. Hendra (Pembina)</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-300">Pembina</span></td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-50 text-purple-700">
                                Persetujuan Mentor
                            </span>
                        </td>
                        <td class="py-3 px-4 text-zinc-700 dark:text-zinc-300">
                            Menyetujui pendaftaran mentor alumni: <strong>Muhammad Dhafin</strong> (Status berubah menjadi Approved).
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

