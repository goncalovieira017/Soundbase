<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-white">Explorar Álbuns</h1>
                <p class="text-sm text-zinc-400 mt-1">Descobre lançamentos e guarda as tuas faixas favoritas.</p>
            </div>

            <form method="GET" action="{{ route('albums.index') }}" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Pesquisar álbum ou artista..."
                       class="rounded-full bg-zinc-900 border-zinc-800 text-zinc-100 placeholder-zinc-500 text-sm px-4 py-2 focus:border-blue-500 focus:ring-blue-500">

                <select name="genre" class="rounded-full bg-zinc-900 border-zinc-800 text-zinc-200 text-sm px-4 py-2 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Todos os géneros</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                            {{ $genre }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-full hover:bg-blue-500 transition">
                    Filtrar
                </button>
                @if(request('search') || request('genre'))
                    <a href="{{ route('albums.index') }}" class="px-4 py-2 bg-zinc-800 text-zinc-300 text-sm rounded-full hover:bg-zinc-700 transition">
                        Limpar
                    </a>
                @endif
            </form>
        </div>

        @if($albums->isEmpty())
            <div class="bg-zinc-900/60 border border-zinc-800 p-12 rounded-2xl text-center text-zinc-400">
                Nenhum álbum encontrado no catálogo.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($albums as $album)
                    <a href="{{ route('albums.show', $album) }}" class="group bg-zinc-900/70 hover:bg-zinc-800/90 border border-zinc-800/70 p-4 rounded-2xl transition duration-200">
                        <div class="relative aspect-square mb-4 overflow-hidden rounded-xl bg-zinc-800 shadow-lg">
                            <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-blue-400">{{ $album->genre }}</span>
                        <h2 class="mt-1 text-base font-bold text-white truncate group-hover:text-blue-400 transition">{{ $album->title }}</h2>
                        <p class="text-sm text-zinc-400 truncate">{{ $album->artist }} • {{ $album->release_year }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
