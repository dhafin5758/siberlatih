@extends('layouts.app', ['title' => 'Buat Modul Materi'])

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
        <nav class="flex items-center gap-2 text-xs text-zinc-500">
            <a href="/mentor/dashboard" class="hover:text-zinc-900 dark:hover:text-zinc-100">Mentor</a>
            <span>/</span>
            <a href="/mentor/materi" class="hover:text-zinc-900 dark:hover:text-zinc-100">Materi</a>
            <span>/</span>
            <span class="text-zinc-900 dark:text-zinc-100 font-medium">Buat Baru</span>
        </nav>

        <div class="space-y-1 pb-4 border-b border-zinc-200 dark:border-zinc-800">
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">FR-06: Penyusunan Modul Materi</span>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">Tambah Modul Materi Baru</h1>
            <p class="text-sm text-zinc-500">Tulis materi pembinaan dalam format Markdown dan sematkan tautan video YouTube.
            </p>
        </div>

        <form action="#" method="POST" class="space-y-6">
            <div
                class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 space-y-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="title">Judul Modul Materi
                        *</label>
                    <input type="text" id="title" name="title" placeholder="contoh: Dasar Reverse Engineering dengan Ghidra"
                        class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="category_id">Kategori Materi
                        *</label>
                    <select id="category_id" name="category_id"
                        class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:bg-zinc-900">
                        <option value="" disabled selected>Pilih Kategori</option>
                        <option value="1">Web Exploitation</option>
                        <option value="2">Cryptography</option>
                        <option value="3">Network & Digital Forensics</option>
                        <option value="4">Reverse Engineering</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="youtube_url">
                            Tautan Video YouTube (Embed)
                        </label>
                        <span class="text-[11px] text-zinc-400">Opsional</span>
                    </div>
                    <input type="url" id="youtube_url" name="youtube_url"
                        value="https://www.youtube.com/watch?v=eNHctKMcAuY"
                        placeholder="https://www.youtube.com/watch?v=eNHctKMcAuY"
                        class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 font-mono text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500">

                    <div class="space-y-1.5 pt-2">
                        <div class="flex items-center justify-between text-[11px] text-zinc-500">
                            <span class="font-medium flex items-center gap-1.5 text-zinc-700 dark:text-zinc-300">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                Pratinjau Pemutar Video (iframe)
                            </span>
                            <span id="preview_status" class="text-emerald-600 dark:text-emerald-400 font-mono text-[10px]">Video terdeteksi</span>
                        </div>
                        <div class="relative w-full aspect-video rounded-xl border border-zinc-200 bg-black overflow-hidden shadow-sm dark:border-zinc-800">
                            <iframe id="youtube_iframe"
                                class="w-full h-full"
                                src="https://www.youtube.com/embed/eNHctKMcAuY"
                                title="YouTube video player"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-zinc-700 dark:text-zinc-300" for="content">Isi Materi
                        (Markdown) *</label>
                    <textarea id="content" rows="10"
                        placeholder="Tuliskan modul pembelajaran menggunakan format Markdown..."
                        class="flex w-full rounded-md border border-zinc-200 bg-transparent px-3 py-2 font-mono text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 dark:border-zinc-800 dark:placeholder:text-zinc-500"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="/mentor/materi"
                    class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 transition-colors">
                    Batal
                </a>
                <button type="button"
                    class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                    Publikasikan Modul
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('youtube_url');
            const iframe = document.getElementById('youtube_iframe');
            const status = document.getElementById('preview_status');

            function updateEmbed(url) {
                if (!url) {
                    status.textContent = 'Menunggu input link YouTube';
                    status.className = 'text-zinc-400 font-mono text-[10px]';
                    return;
                }
                const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
                const match = url.match(regExp);

                if (match && match[2].length === 11) {
                    const videoId = match[2];
                    iframe.src = `https://www.youtube.com/embed/${videoId}`;
                    status.textContent = `ID Video: ${videoId}`;
                    status.className = 'text-emerald-600 dark:text-emerald-400 font-mono text-[10px]';
                } else {
                    status.textContent = 'Format URL belum valid';
                    status.className = 'text-amber-600 dark:text-amber-400 font-mono text-[10px]';
                }
            }

            input.addEventListener('input', (e) => {
                updateEmbed(e.target.value.trim());
            });
        });
    </script>
@endsection