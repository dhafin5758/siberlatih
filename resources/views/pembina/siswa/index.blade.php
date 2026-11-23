@extends('layouts.app', ['title' => 'Data Siswa Terdaftar'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-200 dark:border-zinc-800">
        <div>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Access Control: Read-Only Siswa</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 mt-1">Daftar Siswa SMKN 4 Bandung</h1>
            <p class="text-sm text-zinc-500">Data siswa terdaftar dari jurusan Teknik Komputer & Jaringan (TKJ) dan Rekayasa Perangkat Lunak (RPL).</p>
        </div>
        <div class="flex items-center gap-3">
            <input type="text" placeholder="Cari nama atau NISN..." 
                class="flex h-9 w-60 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
            <select class="flex h-9 rounded-md border border-zinc-200 bg-white px-3 py-1 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                <option value="all">Semua Jurusan</option>
                <option value="TKJ">TKJ</option>
                <option value="RPL">RPL</option>
            </select>
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white shadow-sm overflow-hidden dark:border-zinc-800 dark:bg-zinc-900">
        <div class="p-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between">
            <h3 class="font-bold text-sm text-zinc-900 dark:text-zinc-100">Daftar Akun Siswa Aktif</h3>
            <span class="text-xs text-zinc-400">Total 120 Siswa</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-950/60 text-zinc-500 font-semibold border-b border-zinc-200 dark:border-zinc-800">
                    <tr>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">NISN</th>
                        <th class="py-3 px-4">Jurusan</th>
                        <th class="py-3 px-4">Kelas</th>
                        <th class="py-3 px-4">Angkatan</th>
                        <th class="py-3 px-4 text-center">Challenge Solved</th>
                        <th class="py-3 px-4 text-right">Total Poin</th>
                        <th class="py-3 px-4 text-right">Status Akun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Muhammad Faiq</td>
                        <td class="py-3 px-4 font-mono text-zinc-500">0061234501</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">TKJ</span></td>
                        <td class="py-3 px-4 text-zinc-600 dark:text-zinc-300">XII-TKJ-1</td>
                        <td class="py-3 px-4 text-zinc-500 font-mono">2023</td>
                        <td class="py-3 px-4 text-center font-mono font-medium">11 Soal</td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-zinc-900 dark:text-zinc-50">1.050 PTS</td>
                        <td class="py-3 px-4 text-right"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">Aktif</span></td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Dzia Azizi</td>
                        <td class="py-3 px-4 font-mono text-zinc-500">0061234502</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">RPL</span></td>
                        <td class="py-3 px-4 text-zinc-600 dark:text-zinc-300">XII-RPL-1</td>
                        <td class="py-3 px-4 text-zinc-500 font-mono">2023</td>
                        <td class="py-3 px-4 text-center font-mono font-medium">9 Soal</td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-zinc-900 dark:text-zinc-50">850 PTS</td>
                        <td class="py-3 px-4 text-right"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">Aktif</span></td>
                    </tr>
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/40">
                        <td class="py-3 px-4 font-semibold text-zinc-900 dark:text-zinc-100">Fadhil Ramadhan</td>
                        <td class="py-3 px-4 font-mono text-zinc-500">0071234503</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded font-medium bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">TKJ</span></td>
                        <td class="py-3 px-4 text-zinc-600 dark:text-zinc-300">XI-TKJ-2</td>
                        <td class="py-3 px-4 text-zinc-500 font-mono">2024</td>
                        <td class="py-3 px-4 text-center font-mono font-medium">9 Soal</td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-zinc-900 dark:text-zinc-50">850 PTS</td>
                        <td class="py-3 px-4 text-right"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">Aktif</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

