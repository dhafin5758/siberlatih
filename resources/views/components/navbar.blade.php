<header class="sticky top-0 z-40 w-full border-b border-zinc-200/80 bg-white/80 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-950/80">
    <div class="max-w-7xl mx-auto flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-8">
            <a href="/" class="flex items-center gap-2.5 font-bold text-lg tracking-tight text-zinc-900 dark:text-zinc-50">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-zinc-900 text-white font-mono text-xs dark:bg-white dark:text-zinc-900 shadow-sm">
                    SL#
                </span>
                <span class="flex items-center gap-1.5 font-semibold">
                    SiberLatih
                    <span class="text-[10px] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700">SMK 4</span>
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-1 text-sm font-medium text-zinc-600 dark:text-zinc-400">
                @if(request()->is('pembina*'))
                    <a href="/pembina/dashboard" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('pembina/dashboard') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Dashboard</a>
                    <a href="{{ route('pembina.categories.index') }}" class="px-3 py-1.5 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-900">Kategori</a>
                    <a href="/pembina/mentor" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('pembina/mentor*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Seleksi Mentor</a>
                    <a href="/pembina/siswa" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('pembina/siswa*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Data Siswa</a>
                    <a href="/pembina/activity-logs" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('pembina/activity-logs*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Activity Log</a>
                    <a href="{{ route('pembina.leaderboard') }}" class="px-3 py-1.5 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-900">Leaderboard</a>
                    <a href="/pembina/laporan/progres-siswa" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('pembina/laporan*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Modul Laporan</a>
                @elseif(request()->is('mentor*'))
                    <a href="/mentor/dashboard" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('mentor/dashboard') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Dashboard</a>
                    <a href="/mentor/challenges" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('mentor/challenges*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Kelola Challenge</a>
                    <a href="/mentor/materi" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('mentor/materi*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Modul Materi</a>
                    <a href="{{ route('mentor.leaderboard') }}" class="px-3 py-1.5 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-900">Leaderboard</a>
                    <a href="{{ route('mentor.laporan.rekap-challenge') }}" class="px-3 py-1.5 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-900">Rekap Challenge</a>
                    <a href="/mentor/writeups" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('mentor/writeups*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Review Write-up</a>
                @else
                    <a href="/siswa/dashboard" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('siswa/dashboard') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Dashboard</a>
                    <a href="/siswa/challenges" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('siswa/challenges*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Katalog Challenge</a>
                    <a href="/siswa/materi" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('siswa/materi*') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Materi Belajar</a>
                    <a href="/siswa/leaderboard" class="px-3 py-1.5 rounded-md hover:text-zinc-900 hover:bg-zinc-100 dark:hover:text-zinc-50 dark:hover:bg-zinc-900 {{ request()->is('siswa/leaderboard') ? 'bg-zinc-100 text-zinc-950 font-semibold dark:bg-zinc-900 dark:text-zinc-50' : '' }}">Leaderboard</a>
                @endif
            </nav>
        </div>

        <div class="flex items-center gap-3">
            @if(request()->is('pembina*'))
                <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:border-blue-800 dark:bg-blue-950/50 dark:text-blue-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    Pembina (Guru)
                </span>
                <div class="flex items-center gap-2 pl-2 border-l border-zinc-200 dark:border-zinc-800">
                    <div class="w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 flex items-center justify-center text-xs font-semibold">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ auth()->user()->name }}</div>
                        <div class="text-zinc-500">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            @elseif(request()->is('mentor*'))
                <span class="inline-flex items-center gap-1.5 rounded-full border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-medium text-purple-700 dark:border-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                    Portal Mentor
                </span>
                <div class="flex items-center gap-2 pl-2 border-l border-zinc-200 dark:border-zinc-800">
                    <div class="w-8 h-8 rounded-full bg-zinc-200 dark:bg-zinc-800 flex items-center justify-center text-xs font-semibold">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ auth()->user()->name }}</div>
                        <div class="text-zinc-500">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            @elseif(request()->is('siswa*'))
                <div class="hidden sm:flex items-center gap-2 bg-zinc-100 dark:bg-zinc-900 px-3 py-1 rounded-full text-xs font-medium border border-zinc-200 dark:border-zinc-800">
                    <span class="text-zinc-500">Poin:</span>
                    <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400">{{ number_format((int) (auth()->user()->studentProfile?->total_points ?? 0), 0, ',', '.') }} PTS</span>
                </div>
                <div class="flex items-center gap-2 pl-2 border-l border-zinc-200 dark:border-zinc-800">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 flex items-center justify-center text-xs font-bold border border-emerald-200 dark:border-emerald-800">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ auth()->user()->name }}</div>
                        <div class="text-zinc-500">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            @else
                @guest
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-900 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-50 dark:hover:bg-zinc-900 transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register.siswa') }}" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-900 dark:hover:bg-zinc-200 transition-colors">
                        Daftar Siswa
                    </a>
                @endguest
            @endif

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-900 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-50 dark:hover:bg-zinc-900 transition-colors">
                        Keluar
                    </button>
                </form>
            @endauth
        </div>
    </div>
</header>

