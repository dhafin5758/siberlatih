@extends('layouts.app', ['title' => 'Evaluasi Write-up'])
@section('content')
<div class="max-w-4xl mx-auto px-4 pt-8 space-y-6">
    <a class="text-sm underline" href="{{ route('mentor.writeups.index') }}">Kembali ke daftar</a>
    <h1 class="text-2xl font-bold">{{ $writeup->solve->challenge->title }}</h1>
    <p class="text-sm">Siswa: {{ $writeup->solve->user->name }}</p>
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 whitespace-pre-wrap break-words">{{ $writeup->content }}</div>
    @if(session('success')) <p class="text-emerald-600">{{ session('success') }}</p> @endif
    @can('review', $writeup)
        <form method="POST" action="{{ route('mentor.writeups.update', $writeup) }}" class="rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-4">
            @csrf @method('PATCH')
            <label class="block font-semibold" for="status">Keputusan evaluasi</label>
            <select id="status" name="status" required class="block rounded-md border bg-transparent p-2">
                <option value="accepted" @selected(old('status') === 'accepted')>Diterima</option>
                <option value="needs_revision" @selected(old('status') === 'needs_revision')>Perlu Revisi</option>
            </select>
            @error('status') <p class="text-red-600">{{ $message }}</p> @enderror
            <label class="block font-semibold" for="feedback">Umpan balik</label>
            <textarea id="feedback" name="feedback" required rows="6" class="w-full rounded-md border border-zinc-200 dark:border-zinc-800 bg-transparent p-3">{{ old('feedback') }}</textarea>
            @error('feedback') <p class="text-red-600">{{ $message }}</p> @enderror
            <button type="submit" class="rounded-md bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900 px-5 py-2">Simpan evaluasi</button>
        </form>
    @else
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-2"><h2 class="font-bold">{{ $writeup->status === 'accepted' ? 'Diterima' : 'Perlu Revisi' }}</h2><p class="whitespace-pre-wrap">{{ $writeup->feedback }}</p><p class="text-sm text-zinc-500">{{ $writeup->reviewer?->name }}</p></div>
    @endcan
</div>
@endsection
