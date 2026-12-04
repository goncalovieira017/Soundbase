<x-app-layout>
    <div class="max-w-xl mx-auto">
        <div class="bg-zinc-900/80 border border-zinc-800 rounded-2xl p-6 md:p-8">
            <h1 class="text-2xl font-bold text-white mb-2">Contacte-nos</h1>
            <p class="text-sm text-zinc-400 mb-6">Envia uma mensagem ou sugestão de álbum para a equipa SoundBase.</p>

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-zinc-300">Nome</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100"
                           placeholder="O teu nome completo" class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 placeholder-zinc-600 focus:border-blue-500 focus:ring-blue-500">
                    @error('name')
                        <span class="text-red-400 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-zinc-300">Mensagem</label>
                    <textarea id="message" name="message" rows="4" required minlength="10" maxlength="2000"
                              placeholder="Escreve a tua mensagem aqui..." class="mt-1 w-full rounded-xl bg-zinc-950 border-zinc-800 text-zinc-100 placeholder-zinc-600 focus:border-blue-500 focus:ring-blue-500">{{ old('message') }}</textarea>
                    @error('message')
                        <span class="text-red-400 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-500 transition shadow-lg shadow-blue-600/20">
                    Enviar mensagem
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
