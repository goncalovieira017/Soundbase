<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <div class="bg-zinc-900/80 border border-zinc-800 rounded-2xl p-6 md:p-8">
            <h1 class="text-2xl font-bold text-white mb-6">Adicionar Novo Álbum</h1>

            <form method="POST" action="{{ route('albums.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-zinc-300">Título do Álbum</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                    @error('title') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Artista / Banda</label>
                    <input type="text" name="artist" value="{{ old('artist') }}" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                    @error('artist') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-300">Ano de Lançamento</label>
                        <input type="number" name="release_year" value="{{ old('release_year') }}" required min="1900" max="2030" class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                        @error('release_year') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-300">Género Musical</label>
                        <input type="text" name="genre" value="{{ old('genre') }}" required placeholder="Ex: Hip-Hop, Rock, Pop" class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 placeholder-zinc-600 focus:border-blue-500 focus:ring-blue-500">
                        @error('genre') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Descrição</label>
                    <textarea name="description" rows="3" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                    @error('description') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Imagem da Capa</label>
                    <input type="file" name="cover" accept="image/*" required class="mt-1 w-full text-sm text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500">
                    @error('cover') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('albums.index') }}" class="px-5 py-2 bg-zinc-800 text-zinc-300 rounded-full text-sm font-medium hover:bg-zinc-700">Cancelar</a>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-full text-sm font-semibold hover:bg-blue-500">Guardar Álbum</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
