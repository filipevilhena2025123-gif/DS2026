<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DS2026')</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/60 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="/" class="flex items-center gap-2 font-bold tracking-tight text-slate-900">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-white">DS</span>
                <span>DS2026</span>
            </a>

            <nav class="flex items-center gap-1">
                <a href="/" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Home</a>
                <a href="/teste" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cursos</a>
                <a href="/mundial/matches" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Mundial</a>
                <a href="/sobre" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Sobre</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl px-4 py-8">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200/60 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center gap-2 px-4 py-6 text-sm text-slate-600">
            <div>© {{ date('Y') }} DS2026 • Projeto de exemplo</div>
            <div class="text-xs text-slate-500">Feito com Tailwind CSS</div>
        </div>
    </footer>
</body>
</html>


