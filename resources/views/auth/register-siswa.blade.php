@extends('layouts.auth', ['title' => 'Registrasi Siswa'])

@section('content')
<div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
    <div class="mb-5">
        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300 mb-2">
            FR-01: Registrasi Mandiri Siswa
        </span>
        <h1 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Daftar Akun Siswa</h1>
        <p class="text-xs text-zinc-500 mt-1">Khusus siswa aktif SMKN 4 Bandung jurusan TKJ dan RPL. Akun langsung aktif.</p>
    </div>

    <form action="#" method="POST" class="space-y-4">
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" placeholder="Muhammad Fadhil" 
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="nisn">NISN</label>
            <input type="text" id="nisn" name="nisn" placeholder="0061234567" 
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="jurusan">Jurusan (Hanya TKJ & RPL)</label>
                <select id="jurusan" name="jurusan" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:focus-visible:ring-zinc-300">
                    <option value="" disabled selected>Pilih Jurusan</option>
                    <option value="TKJ">Teknik Komputer & Jaringan (TKJ)</option>
                    <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="kelas">Kelas</label>
                <select id="kelas" name="kelas" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:focus-visible:ring-zinc-300">
                    <option value="" disabled selected>Pilih Kelas</option>
                    <option value="X-1">X - 1</option>
                    <option value="X-2">X - 2</option>
                    <option value="XI-1">XI - 1</option>
                    <option value="XI-2">XI - 2</option>
                    <option value="XII-1">XII - 1</option>
                    <option value="XII-2">XII - 2</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="angkatan">Tahun Angkatan</label>
                <input type="number" id="angkatan" name="angkatan" placeholder="2024" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="siswa@smkn4.id" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" 
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
        </div>

        <button type="button" class="w-full inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
            Daftar Sekarang &rarr;
        </button>
    </form>

    <div class="mt-6 pt-4 border-t border-zinc-100 dark:border-zinc-800 text-center text-xs text-zinc-500">
        Sudah memiliki akun? 
        <a href="/auth/login" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-emerald-600 dark:text-zinc-100">Masuk di sini</a>
    </div>
</div>
@endsection

