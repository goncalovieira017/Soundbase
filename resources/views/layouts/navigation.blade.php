<aside class="w-full md:w-64 bg-black border-b md:border-b-0 md:border-r border-zinc-800/80 flex flex-col justify-between shrink-0">
    <div class="p-6">
        <a href="{{ route('albums.index') }}" class="flex items-center gap-3 text-2xl font-extrabold tracking-tight text-white">
            <span class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white text-lg shadow-lg shadow-blue-600/30">
                ♫
            </span>
            <span>Sound<span class="text-blue-500">Base</span></span>
        </a>

        <nav class="mt-8 space-y-1.5">
            <a href="{{ route('albums.index') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('albums.index') || request()->routeIs('albums.show') ? 'bg-zinc-900 text-blue-400' : 'text-zinc-400 hover:text-white hover:bg-zinc-900/60' }}">
                <span>Catálogo</span>
            </a>

            @auth
                <a href="{{ route('playlist.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('playlist.*') ? 'bg-zinc-900 text-blue-400' : 'text-zinc-400 hover:text-white hover:bg-zinc-900/60' }}">
                    <span>Minha Playlist</span>
                </a>

                @if(auth()->user()->is_admin)
                    <div class="pt-4 mt-4 border-t border-zinc-900">
                        <p class="px-4 text-[11px] font-bold uppercase tracking-wider text-zinc-600 mb-2">Gestão</p>
                        <a href="{{ route('albums.create') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('albums.create') ? 'bg-blue-600 text-white' : 'text-blue-400 hover:bg-zinc-900' }}">
                            <span>+ Novo Álbum</span>
                        </a>
                    </div>
                @endif
            @endauth

            <div class="pt-4 mt-4 border-t border-zinc-900">
                <a href="{{ route('contact.create') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('contact.*') ? 'bg-zinc-900 text-blue-400' : 'text-zinc-400 hover:text-white hover:bg-zinc-900/60' }}">
                    <span>Contacto</span>
                </a>
            </div>
        </nav>
    </div>

    <div class="hidden md:block p-6 text-xs text-zinc-600 border-t border-zinc-900/80">
        SoundBase © 2026
    </div>
</aside>
