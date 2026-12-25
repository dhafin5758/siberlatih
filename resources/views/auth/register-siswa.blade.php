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

    <form action="{{ route('register.siswa.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required placeholder="Muhammad Fadhil"
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
            @error('name')
                <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="nisn">NISN</label>
            <input type="text" id="nisn" name="nisn" value="{{ old('nisn') }}" inputmode="numeric" autocomplete="off" required placeholder="0061234567"
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
            @error('nisn')
                <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="jurusan">Jurusan (Hanya TKJ & RPL)</label>
                <select id="jurusan" name="jurusan" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:focus-visible:ring-zinc-300">
                    <option value="" disabled @selected(old('jurusan') === null)>Pilih Jurusan</option>
                    <option value="TKJ" @selected(old('jurusan') === 'TKJ')>Teknik Komputer & Jaringan (TKJ)</option>
                    <option value="RPL" @selected(old('jurusan') === 'RPL')>Rekayasa Perangkat Lunak (RPL)</option>
                </select>
                @error('jurusan')
                    <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="kelas">Kelas</label>
                <select id="kelas" name="kelas" 
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:focus-visible:ring-zinc-300">
                    <option value="" disabled @selected(old('kelas') === null)>Pilih Kelas</option>
                    <option value="X-1" @selected(old('kelas') === 'X-1')>X - 1</option>
                    <option value="X-2" @selected(old('kelas') === 'X-2')>X - 2</option>
                    <option value="XI-1" @selected(old('kelas') === 'XI-1')>XI - 1</option>
                    <option value="XI-2" @selected(old('kelas') === 'XI-2')>XI - 2</option>
                    <option value="XII-1" @selected(old('kelas') === 'XII-1')>XII - 1</option>
                    <option value="XII-2" @selected(old('kelas') === 'XII-2')>XII - 2</option>
                </select>
                @error('kelas')
                    <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="angkatan">Tahun Angkatan</label>
                <input type="number" id="angkatan" name="angkatan" value="{{ old('angkatan') }}" min="1000" max="9999" required placeholder="2024"
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
                @error('angkatan')
                    <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required placeholder="siswa@smkn4.id"
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
                @error('email')
                    <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required placeholder="Minimal 8 karakter"
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
            @error('password')
                <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
            Daftar Sekarang &rarr;
        </button>
    </form>

    <div class="mt-6 pt-4 border-t border-zinc-100 dark:border-zinc-800 text-center text-xs text-zinc-500">
        Sudah memiliki akun? 
        <a href="{{ route('login') }}" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-emerald-600 dark:text-zinc-100">Masuk di sini</a>
    </div>
</div>
@endsection

