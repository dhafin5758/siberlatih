@extends('layouts.auth', ['title' => 'Masuk'])

@section('content')
<div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
    <div class="mb-5">
        <h1 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Masuk Akun</h1>
        <p class="text-xs text-zinc-500 mt-1">Gunakan akun Siswa, Mentor, atau Pembina untuk melanjutkan.</p>
    </div>

    <form action="#" method="POST" class="space-y-4">
        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="identifier">Email atau NISN</label>
            <input type="text" id="identifier" name="identifier" placeholder="contoh: 21221001 atau nama@smkn4.id" 
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="password">Kata Sandi</label>
                <a href="#" class="text-xs text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-200">Lupa sandi?</a>
            </div>
            <input type="password" id="password" name="password" placeholder="••••••••" 
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm transition-colors placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500 dark:focus-visible:ring-zinc-300">
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300">Pratinjau Masuk Sebagai</label>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <a href="/siswa/dashboard" class="flex items-center justify-center py-2 px-3 rounded-md border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 font-medium text-zinc-700 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-300 dark:hover:bg-zinc-800 transition-colors">
                    Masuk sbg Siswa &rarr;
                </a>
                <a href="/mentor/dashboard" class="flex items-center justify-center py-2 px-3 rounded-md border border-purple-200 bg-purple-50 hover:bg-purple-100 font-medium text-purple-700 dark:border-purple-800 dark:bg-purple-950/40 dark:text-purple-300 transition-colors">
                    Masuk sbg Mentor &rarr;
                </a>
            </div>
        </div>

        <button type="button" class="w-full inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
            Masuk
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-zinc-100 dark:border-zinc-800 text-center space-y-2 text-xs text-zinc-500">
        <div>
            Belum punya akun siswa? 
            <a href="/auth/register-siswa" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-emerald-600 dark:text-zinc-100">Daftar Siswa</a>
        </div>
        <div>
            Tertarik menjadi pembina/mentor? 
            <a href="/auth/register-mentor" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-purple-600 dark:text-zinc-100">Daftar Calon Mentor</a>
        </div>
    </div>
</div>
@endsection

