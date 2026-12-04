<x-app-layout>
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Cabeçalho estilo Spotify -->
        <div class="bg-gradient-to-r from-zinc-900 via-zinc-900 to-blue-950/40 border border-zinc-800 rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-center md:items-end gap-6">
            <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-xl shadow-2xl shrink-0">
            <div class="flex-1 text-center md:text-left">
                <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider bg-blue-500/20 text-blue-400 rounded-full">
                    {{ $album->genre }} • {{ $album->release_year }}
                </span>
                <h1 class="mt-3 text-3xl md:text-5xl font-extrabold text-white tracking-tight">{{ $album->title }}</h1>
                <p class="mt-2 text-lg text-zinc-300 font-semibold">{{ $album->artist }}</p>
                <p class="mt-3 text-zinc-400 text-sm leading-relaxed max-w-2xl">{{ $album->description }}</p>

                @if(auth()->check() && auth()->user()->is_admin)
                    <div class="mt-5 flex flex-wrap justify-center md:justify-start gap-3">
                        <a href="{{ route('albums.edit', $album) }}" class="px-4 py-2 bg-zinc-800 text-zinc-200 text-xs font-semibold rounded-full hover:bg-zinc-700 transition">
                            Editar Álbum
                        </a>
                        <form method="POST" action="{{ route('albums.destroy', $album) }}" onsubmit="return confirm('Eliminar este álbum?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-500/20 text-red-400 text-xs font-semibold rounded-full hover:bg-red-500/30 transition">
                                Eliminar Álbum
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <!-- Lista de Faixas -->
        <div class="bg-zinc-900/60 border border-zinc-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4 px-2">Faixas do Álbum</h2>

            @if($album->songs->isEmpty())
                <p class="text-sm text-zinc-500 px-2">Ainda não existem músicas registadas neste álbum.</p>
            @else
                <div class="space-y-1">
                    @foreach($album->songs as $song)
                        <div class="px-3 py-2.5 rounded-xl hover:bg-zinc-800/70 transition flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="text-sm font-semibold text-zinc-500 w-6 text-right">{{ $song->track_number }}</span>
                                <div class="truncate">
                                    <p class="font-semibold text-zinc-100 truncate">{{ $song->title }}</p>
                                    <p class="text-xs text-zinc-500">{{ $song->duration }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                @auth
                                    @if(auth()->user()->playlist->contains($song->id))
                                        <form method="POST" action="{{ route('playlist.destroy', $song) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-zinc-800 text-red-400 text-xs font-semibold rounded-full hover:bg-zinc-700 transition">
                                                Remover
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('playlist.store', $song) }}">
                                            @csrf
                                            <button type="submit" class="px-3.5 py-1.5 bg-blue-600/20 text-blue-400 text-xs font-semibold rounded-full hover:bg-blue-600 hover:text-white transition">
                                                + Playlist
                                            </button>
                                        </form>
                                    @endif

                                    @if(auth()->user()->is_admin)
                                        <a href="{{ route('songs.edit', $song) }}" class="px-3 py-1.5 bg-zinc-800 text-zinc-300 text-xs rounded-full hover:bg-zinc-700">
                                            Editar
                                        </a>
                                        <form method="POST" action="{{ route('songs.destroy', $song) }}" onsubmit="return confirm('Apagar música?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-red-500/20 text-red-400 text-xs rounded-full hover:bg-red-500/30">
                                                Apagar
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if(auth()->check() && auth()->user()->is_admin)
                <div class="mt-6 pt-6 border-t border-zinc-800">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400 mb-3">Adicionar Nova Faixa</h3>
                    <form method="POST" action="{{ route('songs.store', $album) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        @csrf
                        <input type="number" name="track_number" placeholder="Nº (ex: 1)" required min="1"
                               class="rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 placeholder-zinc-500 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <input type="text" name="title" placeholder="Nome da música" required
                               class="sm:col-span-2 rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 placeholder-zinc-500 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <div class="flex gap-2">
                            <input type="text" name="duration" placeholder="3:45" required
                                   class="w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 placeholder-zinc-500 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-500 shrink-0">
                                +
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
