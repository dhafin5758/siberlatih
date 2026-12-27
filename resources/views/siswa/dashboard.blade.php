@extends('layouts.app', ['title' => 'Beranda Siswa'])

@section('content')
<div class="mx-auto max-w-7xl space-y-8 px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ $user->name }}!</h1>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">{{ $solvedCount === 0 ? 'Mulai belajar keamanan siber dari materi dasar, lalu coba latihan pertamamu.' : 'Lanjutkan latihan dan pantau hasil belajarmu di sini.' }}</p>
        </div>
        @if($profile)
            <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">{{ $profile->jurusan }} · Kelas {{ $profile->kelas }} · Angkatan {{ $profile->angkatan }}</p>
        @endif
    </div>

    <section class="grid gap-4 lg:grid-cols-[minmax(0,1.65fr)_minmax(0,1fr)]" aria-label="Langkah berikutnya dan progres">
        <div class="relative overflow-hidden rounded-2xl bg-emerald-950 p-6 text-white sm:p-8 dark:bg-emerald-950">
            <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-28 size-80 rounded-full border-[45px] border-emerald-400/10"></div>
            <div class="relative max-w-xl space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-200"><span class="size-2 rounded-full bg-emerald-300"></span> {{ $solvedCount === 0 ? 'Mulai dari sini' : 'Langkah berikutnya' }}</span>
                @if($nextChallenge)
                    <div>
                        <p class="mb-1 text-sm font-medium text-emerald-200">{{ $nextChallenge->category?->name ?? 'Latihan CTF' }} · {{ $nextChallenge->difficultyLabel() }} · {{ $nextChallenge->points }} poin</p>
                        <h2 class="text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">{{ $nextChallenge->title }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-emerald-100/85">{{ $solvedCount === 0 && $nextMaterial ? 'Baca materi terkait untuk memahami konsepnya, kemudian temukan flag pada challenge ini.' : 'Coba challenge ini untuk menambah poin. Jika kesulitan, gunakan materi terkait sebagai panduan.' }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        @if($solvedCount === 0 && $nextMaterial)
                            <a href="{{ route('siswa.materi.show', $nextMaterial) }}" class="rounded-lg bg-emerald-300 px-5 py-3 text-sm font-bold text-emerald-950 hover:bg-emerald-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Mulai belajar →</a>
                            <a href="{{ route('siswa.challenges.show', $nextChallenge) }}" class="rounded-lg border border-emerald-600/70 px-4 py-3 text-sm font-semibold hover:bg-emerald-900">Langsung coba challenge</a>
                        @else
                            <a href="{{ route('siswa.challenges.show', $nextChallenge) }}" class="rounded-lg bg-emerald-300 px-5 py-3 text-sm font-bold text-emerald-950 hover:bg-emerald-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Kerjakan challenge →</a>
                            @if($nextMaterial)<a href="{{ route('siswa.materi.show', $nextMaterial) }}" class="rounded-lg border border-emerald-600/70 px-4 py-3 text-sm font-semibold hover:bg-emerald-900">Pelajari materi terkait</a>@endif
                        @endif
                    </div>
                @elseif($totalPublishedChallenges > 0)
                    <h2 class="text-2xl font-extrabold sm:text-3xl">Semua latihan aktif selesai!</h2>
                    <p class="text-sm leading-relaxed text-emerald-100/85">{{ $writeupsToSubmit > 0 ? 'Catat langkah penyelesaianmu di Write-up Saya agar mentor bisa memberi umpan balik.' : 'Tinjau hasil latihan dan umpan balik mentor, atau pelajari kembali topik favoritmu.' }}</p>
                    <a href="{{ route('siswa.writeups.index') }}" class="inline-flex rounded-lg bg-emerald-300 px-5 py-3 text-sm font-bold text-emerald-950 hover:bg-emerald-200">Buka Write-up Saya →</a>
                @elseif($latestMaterials->isNotEmpty())
                    <h2 class="text-2xl font-extrabold sm:text-3xl">Mulai dari materi dasar</h2>
                    <p class="text-sm text-emerald-100/85">Challenge baru akan tersedia setelah dipublikasikan mentor. Sambil menunggu, pelajari materi yang tersedia.</p>
                    <a href="{{ route('siswa.materi.index') }}" class="inline-flex rounded-lg bg-emerald-300 px-5 py-3 text-sm font-bold text-emerald-950 hover:bg-emerald-200">Buka materi →</a>
                @else
                    <h2 class="text-2xl font-extrabold sm:text-3xl">Selamat datang di SiberLatih</h2>
                    <p class="text-sm text-emerald-100/85">Mentor belum mempublikasikan materi atau challenge. Cek kembali nanti untuk memulai latihan.</p>
                    <a href="{{ route('siswa.materi.index') }}" class="inline-flex rounded-lg bg-emerald-300 px-5 py-3 text-sm font-bold text-emerald-950 hover:bg-emerald-200">Lihat materi →</a>
                @endif
            </div>
        </div>
        <div class="flex flex-col justify-between gap-5 rounded-2xl border border-zinc-200 bg-white p-5 sm:p-6 dark:border-zinc-800 dark:bg-zinc-900">
            <div>
                <div class="flex items-center justify-between gap-3"><h2 class="font-bold">Progres latihan</h2><span class="text-sm font-semibold text-emerald-700 dark:text-emerald-300">{{ $progressPercent }}%</span></div>
                <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800" role="progressbar" aria-label="Progres challenge aktif" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100"><div class="h-full rounded-full bg-emerald-600 dark:bg-emerald-400" style="width: {{ $progressPercent }}%"></div></div>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ $publishedSolvedCount }} dari {{ $totalPublishedChallenges }} challenge aktif selesai</p>
                @if($solvedCount > $publishedSolvedCount)<p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $solvedCount }} challenge telah kamu selesaikan sepanjang waktu.</p>@endif
            </div>
            <div class="grid grid-cols-2 gap-3 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                <div><p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Total poin</p><p class="mt-1 text-2xl font-extrabold tracking-tight">{{ number_format($totalPoints, 0, ',', '.') }}</p></div>
                <div><p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Peringkat</p><p class="mt-1 text-2xl font-extrabold tracking-tight">#{{ $rank }} <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">/ {{ $totalStudents }}</span></p></div>
            </div>
            <a href="{{ route('siswa.leaderboard') }}" class="rounded-lg border border-zinc-200 px-3 py-2.5 text-center text-sm font-semibold hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">Lihat peringkat</a>
        </div>
    </section>

    @if($writeupsToSubmit > 0)
        <section class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 dark:border-amber-900 dark:bg-amber-950/50">
            <div><h2 class="text-sm font-bold text-amber-900 dark:text-amber-200">{{ $writeupsToSubmit }} challenge siap ditulis write-up</h2><p class="mt-1 text-sm text-amber-800 dark:text-amber-300">Lengkapi penjelasan solusi untuk mendapatkan evaluasi dari mentor.</p></div>
            <a href="{{ route('siswa.writeups.index') }}" class="rounded-lg border border-amber-300 bg-white px-4 py-2.5 text-sm font-semibold text-amber-900 hover:bg-amber-100 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-200">Lihat yang belum ditulis →</a>
        </section>
    @endif

    <section aria-labelledby="topics-heading" class="space-y-4">
        @php
            $topicDescriptions = [
                'web exploitation' => 'Pahami cara kerja dan celah keamanan aplikasi web.',
                'network forensics' => 'Analisis lalu lintas jaringan untuk mencari bukti digital.',
                'cryptography' => 'Pecahkan pesan yang disandikan dan pahami enkripsi.',
                'reverse engineering' => 'Pelajari cara kerja program melalui analisis logikanya.',
            ];
        @endphp
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div><h2 id="topics-heading" class="text-xl font-bold tracking-tight">Pilih topik belajar</h2><p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">Buka materi, lalu praktikkan konsep dengan challenge satu topik.</p></div>
            <a href="{{ route('siswa.materi.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Semua materi →</a>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($categories as $category)
                @php($percent = $category->published_challenges_count > 0 ? round(100 * $category->solved_challenges_count / $category->published_challenges_count) : 0)
                <article class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex-1">
                        <h3 class="font-bold leading-snug">{{ $category->name }}</h3>
                        @if(isset($topicDescriptions[mb_strtolower($category->name)]))<p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">{{ $topicDescriptions[mb_strtolower($category->name)] }}</p>@endif
                        <p class="mt-2 text-xs text-zinc-600 dark:text-zinc-400">{{ $category->published_materials_count }} materi · {{ $category->published_challenges_count }} challenge</p>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs font-medium text-zinc-500 dark:text-zinc-400"><span>Challenge selesai</span><span>{{ $category->solved_challenges_count }}/{{ $category->published_challenges_count }}</span></div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800"><div class="h-full rounded-full bg-emerald-600" style="width: {{ $percent }}%"></div></div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        @if($category->published_materials_count > 0)<a href="{{ route('siswa.materi.index', ['category' => $category->id]) }}" class="rounded-lg bg-emerald-50 px-2 py-2 text-center text-xs font-semibold text-emerald-800 hover:bg-emerald-100 dark:bg-emerald-950 dark:text-emerald-300">Belajar</a>@endif
                        @if($category->published_challenges_count > 0)<a href="{{ route('siswa.challenges.index', ['category' => $category->id]) }}" class="rounded-lg border border-zinc-200 px-2 py-2 text-center text-xs font-semibold hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800">Latihan</a>@endif
                        @if(!$category->published_materials_count && !$category->published_challenges_count)<span class="col-span-2 text-xs text-zinc-500 dark:text-zinc-400">Konten belum tersedia.</span>@endif
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-dashed border-zinc-300 p-5 text-sm text-zinc-500 dark:text-zinc-400 dark:border-zinc-700 sm:col-span-2 lg:col-span-4">Topik belajar akan tampil setelah kategori tersedia.</p>
            @endforelse
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-2"><h2 class="text-lg font-bold">Latihan lainnya</h2><a href="{{ route('siswa.challenges.index', ['status' => 'unsolved']) }}" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Lihat semua →</a></div>
            <div class="divide-y divide-zinc-100 overflow-hidden rounded-xl border border-zinc-200 bg-white dark:divide-zinc-800 dark:border-zinc-800 dark:bg-zinc-900">
                @forelse($recommendedChallenges->skip(1) as $challenge)
                    <a href="{{ route('siswa.challenges.show', $challenge) }}" class="flex items-center justify-between gap-3 p-4 transition-colors hover:bg-zinc-50 focus-visible:outline-2 focus-visible:outline-emerald-600 dark:hover:bg-zinc-800">
                        <div class="min-w-0"><h3 class="text-sm font-semibold break-words">{{ $challenge->title }}</h3><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $challenge->category?->name ?? 'Umum' }} · {{ $challenge->points }} poin</p></div>
                        <div class="flex shrink-0 items-center gap-2"><x-challenge-difficulty :challenge="$challenge"/><span aria-hidden="true" class="text-emerald-700 dark:text-emerald-400">→</span></div>
                    </a>
                @empty
                    <p class="p-5 text-sm text-zinc-500 dark:text-zinc-400">{{ $nextChallenge ? 'Mulai dengan rekomendasi di atas. Tidak ada challenge lain yang belum selesai.' : 'Belum ada challenge lain yang tersedia.' }}</p>
                @endforelse
            </div>
        </div>
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-2"><h2 class="text-lg font-bold">Write-up & umpan balik</h2><a href="{{ route('siswa.writeups.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Write-up saya →</a></div>
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                <div class="grid grid-cols-3 gap-3 text-center">
                    <div><p class="text-xl font-extrabold text-amber-700 dark:text-amber-300">{{ $writeupsToSubmit }}</p><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Belum ditulis</p></div>
                    <div><p class="text-xl font-extrabold">{{ $pendingWriteupsCount }}</p><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Menunggu review</p></div>
                    <div><p class="text-xl font-extrabold text-emerald-700 dark:text-emerald-400">{{ $acceptedWriteupsCount }}</p><p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Diterima</p></div>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">{{ $writeupsToSubmit > 0 ? 'Ada challenge yang sudah selesai. Tuliskan cara kamu menemukan flag agar mentor dapat mengevaluasi.' : 'Setelah menemukan flag, kirim write-up untuk mendapatkan masukan dari mentor.' }}</p>
                @foreach($reviewedWriteups as $writeup)
                    <a href="{{ route('siswa.writeups.show', $writeup) }}" class="mt-3 flex items-center justify-between gap-2 rounded-lg border border-zinc-200 p-3 text-sm hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800"><span class="font-medium">{{ $writeup->solve->challenge->title }}</span><span class="shrink-0 text-xs font-semibold {{ $writeup->status === 'accepted' ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-300' }}">{{ $writeup->status === 'accepted' ? 'Diterima' : 'Perlu revisi' }} →</span></a>
                @endforeach
                <a href="{{ route('siswa.writeups.index') }}" class="mt-4 block rounded-lg bg-zinc-900 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-900">{{ $writeupsToSubmit > 0 ? 'Tulis write-up' : 'Lihat riwayat write-up' }}</a>
            </div>
        </div>
    </section>

    @if($latestMaterials->isNotEmpty())
        <section class="space-y-3" aria-labelledby="latest-heading">
            <div class="flex items-center justify-between gap-3"><h2 id="latest-heading" class="text-lg font-bold">Materi terbaru</h2><a href="{{ route('siswa.materi.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Buka materi →</a></div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($latestMaterials as $material)
                    <a href="{{ route('siswa.materi.show', $material) }}" class="rounded-xl border border-zinc-200 bg-white p-4 hover:border-emerald-400 dark:border-zinc-800 dark:bg-zinc-900"><p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $material->category?->name ?? 'Umum' }} · {{ $material->youtube_url ? 'Teks & video' : 'Teks' }}</p><p class="mt-2 text-sm font-semibold">{{ $material->title }}</p><p class="mt-3 text-xs font-semibold text-emerald-700 dark:text-emerald-400">Baca materi →</p></a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
