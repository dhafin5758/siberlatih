@extends('layouts.auth', ['title' => 'Pendaftaran Calon Mentor'])

@section('content')
<div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
    <div class="mb-5">
        <span class="inline-flex items-center rounded-full border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-medium text-purple-800 dark:border-purple-800 dark:bg-purple-950/50 dark:text-purple-300 mb-2">
            FR-02 & BR-01: Seleksi Calon Mentor
        </span>
        <h1 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Pendaftaran Mentor</h1>
        <p class="text-xs text-zinc-500 mt-1">Pendaftaran tersedia untuk alumni, guru, dan expert. Akun akan ditinjau oleh Pembina terlebih dahulu.</p>
    </div>

    <form action="{{ route('register.mentor.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="name">Nama Lengkap & Gelar</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required placeholder="Budi Santoso, S.Kom"
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
            @error('name')
                <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required placeholder="mentor@alumni.id"
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
                @error('email')
                    <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="mentor_type">Jenis Mentor</label>
                <select id="mentor_type" name="mentor_type" required
                    class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900 dark:focus-visible:ring-zinc-300">
                    <option value="" disabled @selected(old('mentor_type') === null)>Pilih jenis mentor</option>
                    <option value="alumni" @selected(old('mentor_type') === 'alumni')>Alumni SMKN 4 Bandung</option>
                    <option value="guru" @selected(old('mentor_type') === 'guru')>Guru</option>
                    <option value="expert" @selected(old('mentor_type') === 'expert')>Expert / Praktisi</option>
                </select>
                @error('mentor_type')
                    <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="cv_file">
                Berkas CV & Portofolio CTF <span class="text-red-500">* (Wajib PDF, Maks. 5MB)</span>
            </label>
            <div class="flex items-center justify-center w-full">
                <label for="cv_file" class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-zinc-200 rounded-lg cursor-pointer bg-zinc-50/50 hover:bg-zinc-100/50 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:bg-zinc-800/60 transition-colors">
                    <div class="flex flex-col items-center justify-center pt-3 pb-3">
                        <svg class="w-6 h-6 mb-1 text-zinc-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                        </svg>
                        <p class="text-xs text-zinc-500"><span class="font-semibold text-zinc-800 dark:text-zinc-200">Klik untuk upload CV</span> atau drag & drop</p>
                        <p class="text-[10px] text-zinc-400">PDF portofolio atau bukti riwayat CTF / sertifikasi</p>
                    </div>
                    <input id="cv_file" name="cv_file" type="file" accept=".pdf,application/pdf" required class="hidden" />
                </label>
            </div>
            @error('cv_file')
                <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required placeholder="Minimal 8 karakter"
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
            @error('password')
                <p class="text-xs text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="rounded-md bg-amber-50 p-3 text-xs text-amber-800 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60">
            <strong>Catatan Seleksi:</strong> Berkas akan diverifikasi oleh Pembina. Status persetujuan dapat dipantau di akun ini setelah mendaftar.
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
            Kirim Pengajuan Calon Mentor &rarr;
        </button>
    </form>

    <div class="mt-6 pt-4 border-t border-zinc-100 dark:border-zinc-800 text-center text-xs text-zinc-500">
        Sudah pernah mendaftar? 
        <a href="{{ route('login') }}" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-purple-600 dark:text-zinc-100">Masuk untuk cek status</a>
    </div>
</div>
@endsection

