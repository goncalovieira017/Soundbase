<x-app-layout>
    <div class="max-w-5xl mx-auto">
        <div class="bg-gradient-to-r from-blue-950/50 to-zinc-900 border border-zinc-800 rounded-2xl p-6 md:p-8 mb-6">
            <span class="text-xs font-bold uppercase tracking-widest text-blue-400">Biblioteca Pessoal</span>
            <h1 class="text-3xl font-extrabold text-white mt-1">A Minha Playlist</h1>
            <p class="text-sm text-zinc-400 mt-1">{{ $songs->count() }} {{ $songs->count() === 1 ? 'música guardada' : 'músicas guardadas' }}</p>
        </div>

        <div class="bg-zinc-900/60 border border-zinc-800 rounded-2xl p-6">
            @if($songs->isEmpty())
                <p class="text-zinc-400 text-sm">Ainda não adicionaste nenhuma música à tua playlist. Explora o <a href="{{ route('albums.index') }}" class="text-blue-400 underline">catálogo</a>!</p>
            @else
                <div class="space-y-1">
                    @foreach($songs as $song)
                        <div class="px-3 py-2.5 rounded-xl hover:bg-zinc-800/70 transition flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <img src="{{ $song->album->cover_url }}" alt="{{ $song->album->title }}" class="w-12 h-12 object-cover rounded-lg shrink-0">
                                <div class="truncate">
                                    <p class="font-bold text-white truncate">{{ $song->title }}</p>
                                    <p class="text-xs text-zinc-400 truncate">
                                        {{ $song->album->artist }} •
                                        <a href="{{ route('albums.show', $song->album) }}" class="text-blue-400 hover:underline">{{ $song->album->title }}</a>
                                        ({{ $song->duration }})
                                    </p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('playlist.destroy', $song) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3.5 py-1.5 bg-zinc-800 text-red-400 text-xs font-semibold rounded-full hover:bg-zinc-700 transition">
                                    Remover
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
