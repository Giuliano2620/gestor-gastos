<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gestor de gastos')</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
            <a href="{{ route('transactions.index') }}" class="text-xl font-bold text-emerald-600">
                Gestor de gastos
            </a>

            <nav class="flex items-center gap-4 text-sm">
                @auth
                    <span class="text-slate-500">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-rose-600 hover:underline">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:underline">Ingresar</a>
                    <a href="{{ route('register') }}" class="text-emerald-600 hover:underline">Registrarse</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-emerald-100 px-4 py-3 text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>