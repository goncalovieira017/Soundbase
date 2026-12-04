<x-app-layout>
    <div class="max-w-xl mx-auto">
        <div class="bg-zinc-900/80 border border-zinc-800 rounded-2xl p-6 md:p-8">
            <h1 class="text-2xl font-bold text-white mb-6">Editar Música</h1>

            <form method="POST" action="{{ route('songs.update', $song) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Número da Faixa</label>
                    <input type="number" name="track_number" value="{{ old('track_number', $song->track_number) }}" required min="1" class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Título da Música</label>
                    <input type="text" name="title" value="{{ old('title', $song->title) }}" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-300">Duração (ex: 3:45)</label>
                    <input type="text" name="duration" value="{{ old('duration', $song->duration) }}" required class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('albums.show', $song->album_id) }}" class="px-5 py-2 bg-zinc-800 text-zinc-300 rounded-full text-sm font-medium hover:bg-zinc-700">Cancelar</a>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-full text-sm font-semibold hover:bg-blue-500">Guardar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
