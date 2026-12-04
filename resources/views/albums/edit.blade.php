<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <div class="bg-zinc-900/80 border border-zinc-800 rounded-2xl p-6 md:p-8">
            <h1 class="text-2xl font-bold text-white mb-6">Editar Álbum</h1>

            <form method="POST" action="{{ route('albums.update', $album) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Título do Álbum</label>
                    <input type="text" name="title" value="{{ old('title', $album->title) }}" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Artista / Banda</label>
                    <input type="text" name="artist" value="{{ old('artist', $album->artist) }}" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-300">Ano de Lançamento</label>
                        <input type="number" name="release_year" value="{{ old('release_year', $album->release_year) }}" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-300">Género Musical</label>
                        <input type="text" name="genre" value="{{ old('genre', $album->genre) }}" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Descrição</label>
                    <textarea name="description" rows="3" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">{{ old('description', $album->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Nova Capa (opcional)</label>
                    <input type="file" name="cover" accept="image/*" class="mt-1 w-full text-sm text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-zinc-800 file:text-zinc-200 hover:file:bg-zinc-700">
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('albums.show', $album) }}" class="px-5 py-2 bg-zinc-800 text-zinc-300 rounded-full text-sm font-medium hover:bg-zinc-700">Cancelar</a>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-full text-sm font-semibold hover:bg-blue-500">Atualizar Álbum</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
