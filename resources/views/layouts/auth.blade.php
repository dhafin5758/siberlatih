<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-50 dark:bg-zinc-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Autentikasi' }} - SiberLatih</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        code, pre, .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-4 bg-zinc-50/60 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-50 antialiased">
    <div class="w-full max-w-md py-8">
        <div class="flex flex-col items-center mb-6 text-center">
            <a href="/" class="font-bold text-2xl tracking-tight text-zinc-950 dark:text-white">SiberLatih</a>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-zinc-600 underline underline-offset-4 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100">
                        Keluar dari akun
                    </button>
                </form>
            @endauth
        </div>

        @yield('content')
    </div>
</body>
</html>

