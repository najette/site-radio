<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            Détail de l'article
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold text-white mb-2">{{ $article->titre }}</h3>
                <div class="mb-4 text-gray-300">{{ $article->description }}</div>
                @if ($article->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $article->image) }}" alt="Image" class="rounded h-48">
                    </div>
                @endif
                @if ($article->video)
                    <div class="mb-4">
                        <a href="{{ $article->video }}" target="_blank" class="text-blue-400 hover:underline">Voir la vidéo</a>
                    </div>
                @endif
                <div class="text-gray-400 text-sm">
                    Publié le
                    @if ($article->created_at)
                        {{ $article->created_at->format('d/m/Y') }}
                    @else
                        <span class="italic">Date inconnue</span>
                    @endif
                </div>

                <div class="mt-6">
                    <a href="{{ route('articles.edit', ['article' => $article->id]) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Éditer</a>
                    <a href="{{ route('articles.index') }}" class="ml-4 text-gray-400 hover:text-white">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
