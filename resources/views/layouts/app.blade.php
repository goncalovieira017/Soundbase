<!DOCTYPE html>
<html lang="pt" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SoundBase</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-zinc-950 text-zinc-100 selection:bg-blue-500 selection:text-white">
    <div class="min-h-screen flex flex-col md:flex-row">
        @include('layouts.navigation')

        <div class="flex-1 flex flex-col min-w-0 bg-gradient-to-b from-zinc-900 via-zinc-950 to-black">
            <header class="h-16 px-6 flex items-center justify-between border-b border-zinc-800/80 bg-zinc-950/70 backdrop-blur-md sticky top-0 z-10">
                <span class="text-xs uppercase tracking-widest text-zinc-500 font-semibold">
                    Streaming & Catálogo
                </span>

                <div class="flex items-center gap-4">
                    @auth
                        <div class="flex items-center gap-2 bg-zinc-900 border border-zinc-800 px-3.5 py-1.5 rounded-full">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span class="text-sm font-medium text-zinc-200">{{ auth()->user()->name }}</span>
                            @if(auth()->user()->is_admin)
                                <span class="ml-1 px-2 py-0.5 text-[10px] font-bold uppercase bg-blue-500/20 text-blue-400 rounded-full">Admin</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-zinc-400 hover:text-red-400 transition">
                                Sair
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-zinc-300 hover:text-white transition">Entrar</a>
                        <a href="{{ route('register') }}" class="px-4 py-1.5 text-sm font-semibold text-white bg-blue-600 rounded-full hover:bg-blue-500 transition shadow-lg shadow-blue-600/20">
                            Registar
                        </a>
                    @endauth
                </div>
            </header>

            @if(session('success'))
                <div class="px-6 pt-4">
                    <div class="p-3.5 bg-blue-500/10 border border-blue-500/30 text-blue-300 text-sm rounded-xl">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <main class="flex-1 p-6 md:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
