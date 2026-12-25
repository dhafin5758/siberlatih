@extends('layouts.app', ['title' => 'Tambah Challenge CTF'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Tambah Challenge CTF</h1>
        <p class="text-sm text-zinc-500">Buat soal CTF baru dengan flag terenkripsi, lampiran opsional, dan relasi materi.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mentor.challenges.store') }}" enctype="multipart/form-data" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Judul Challenge</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Kategori</label>
                <select name="category_id" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Poin</label>
                <input type="number" name="points" value="{{ old('points', 100) }}" min="10" max="10000" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Status</label>
                <select name="status" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                    <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status') === 'published')>Dipublikasikan (Published)</option>
                    <option value="closed" @selected(old('status') === 'closed')>Ditutup (Closed)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Flag (Akan Dienkripsi)</label>
            <input type="text" name="flag" value="{{ old('flag') }}" placeholder="FLAG{contoh_flag_2026}" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm font-mono dark:border-zinc-700 dark:bg-zinc-950" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Deskripsi Soal (Markdown)</label>
            <textarea name="description" rows="8" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm font-mono dark:border-zinc-700 dark:bg-zinc-950">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Lampiran File (ZIP/PCAP/Binary/TXT, Opsional)</label>
            <input type="file" name="attachment" class="w-full text-sm text-zinc-600" />
            <label class="block mt-3 text-sm">Tingkat kesulitan</label>
            <select name="difficulty" class="w-full rounded-md border border-zinc-300 bg-transparent px-3 py-2">
                <option value="">Otomatis berdasarkan poin</option>
                @foreach(['easy', 'medium', 'hard'] as $difficulty)
                    <option value="{{ $difficulty }}" @selected(old('difficulty', null) === $difficulty)>{{ ucfirst($difficulty) }}</option>
                @endforeach
            </select>
            <label class="block mt-3 text-sm">Tautan eksternal (opsional)</label>
            <input type="url" name="external_url" value="{{ old('external_url', '') }}" class="w-full rounded-md border border-zinc-300 bg-transparent px-3 py-2" />
            @error('external_url') <p class="text-red-600">{{ $message }}</p> @enderror
            @error('difficulty') <p class="text-red-600">{{ $message }}</p> @enderror

        </div>

        @if ($materials->isNotEmpty())
            <div>
                <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Tautkan Materi Terkait (Opsional)</label>
                <select name="material_ids[]" multiple class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                    @foreach ($materials as $material)
                        <option value="{{ $material->id }}" @selected(in_array($material->id, old('material_ids', [])))>{{ $material->title }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('mentor.challenges.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-300">Batal</a>
            <button type="submit" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900">Simpan Challenge</button>
        </div>
    </form>
</div>
@endsection
