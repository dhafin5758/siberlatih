@extends('layouts.app', ['title' => 'Edit Modul Materi'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
    <div class="pb-4 border-b border-zinc-200 dark:border-zinc-800">
        <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Edit Modul Materi</h1>
        <p class="text-sm text-zinc-500">Author asli: <strong>{{ $material->author?->name ?? '-' }}</strong> (tidak berubah saat edit kolaborasi).</p>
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

    <form method="POST" action="{{ route('mentor.materi.update', $material) }}" class="space-y-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Judul Materi</label>
            <input type="text" name="title" value="{{ old('title', $material->title) }}" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Kategori</label>
                <select name="category_id" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $material->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Status</label>
                <select name="status" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                    <option value="draft" @selected(old('status', $material->status) === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $material->status) === 'published')>Dipublikasikan (Published)</option>
                    <option value="hidden" @selected(old('status', $material->status) === 'hidden')>Disembunyikan (Hidden)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">URL Video YouTube (Opsional)</label>
            <input type="url" name="youtube_url" value="{{ old('youtube_url', $material->youtube_url) }}" class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Konten Materi (Markdown)</label>
            <textarea name="content" rows="10" required class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm font-mono dark:border-zinc-700 dark:bg-zinc-950">{{ old('content', $material->content) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('mentor.materi.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-300">Batal</a>
            <button type="submit" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
