@php
    $links = [
        ['route' => 'siswa.dashboard', 'pattern' => 'siswa.dashboard', 'label' => 'Beranda'],
        ['route' => 'siswa.materi.index', 'pattern' => 'siswa.materi.*', 'label' => 'Belajar'],
        ['route' => 'siswa.challenges.index', 'pattern' => 'siswa.challenges.*', 'label' => 'Latihan CTF'],
        ['route' => 'siswa.writeups.index', 'pattern' => 'siswa.writeups.*', 'label' => 'Write-up'],
        ['route' => 'siswa.leaderboard', 'pattern' => 'siswa.leaderboard', 'label' => 'Peringkat'],
    ];
@endphp
<header class="sticky top-0 z-40 border-b border-zinc-200 bg-white/95 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/95">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">
            <a href="{{ route('siswa.dashboard') }}" class="flex shrink-0 items-center gap-2.5 font-bold tracking-tight" aria-label="SiberLatih, beranda siswa">
                <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-700 font-mono text-xs text-white dark:bg-emerald-400 dark:text-emerald-950">SL#</span>
                <span class="text-lg">SiberLatih<span class="hidden sm:inline pl-1 text-xs font-medium text-zinc-500 dark:text-zinc-400">SMK 4</span></span>
            </a>
            <nav aria-label="Navigasi siswa" class="hidden lg:flex items-center gap-1">
                @foreach($links as $link)
                    <a href="{{ route($link['route']) }}" @if(request()->routeIs($link['pattern'])) aria-current="page" @endif
                       @class(['rounded-lg px-3 py-2.5 text-sm font-semibold whitespace-nowrap transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600', 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' => request()->routeIs($link['pattern']), 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-900' => !request()->routeIs($link['pattern'])])>{{ $link['label'] }}</a>
                @endforeach
            </nav>
            <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                <span class="shrink-0 rounded-lg bg-emerald-50 px-2.5 py-2 text-xs font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300"><span id="student-nav-points" class="font-mono">{{ number_format((int) (auth()->user()->studentProfile?->total_points ?? 0), 0, ',', '.') }}</span> PTS</span>
                <span title="{{ auth()->user()->name }}" class="hidden xl:block max-w-32 truncate text-sm font-medium text-zinc-600 dark:text-zinc-300">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg border border-zinc-200 px-3 py-2 text-xs font-semibold hover:bg-zinc-100 focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-800 dark:hover:bg-zinc-900">Keluar</button>
                </form>
            </div>
        </div>
        <nav aria-label="Navigasi siswa" class="grid grid-cols-5 gap-1 border-t border-zinc-100 py-2 lg:hidden dark:border-zinc-800">
            @foreach($links as $link)
                <a href="{{ route($link['route']) }}" @if(request()->routeIs($link['pattern'])) aria-current="page" @endif
                   @class(['flex min-h-11 items-center justify-center rounded-lg px-1 text-center text-xs sm:text-sm font-semibold leading-tight focus-visible:outline-2 focus-visible:outline-emerald-600', 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' => request()->routeIs($link['pattern']), 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-900' => !request()->routeIs($link['pattern'])])>{{ $link['label'] }}</a>
            @endforeach
        </nav>
    </div>
</header>
