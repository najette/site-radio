<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            Gestion des articles
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('articles.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    + Ajouter un article
                </a>
            </div>
                @if(session('success'))
                    <div class="mb-4 p-4 rounded bg-green-600 text-white shadow">
                        {{ session('success') }}
                    </div>
                @endif

            <div class="bg-gray-800 overflow-x-auto shadow-sm sm:rounded-lg p-6">
                @if ($articles->count())
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-gray-300">Titre</th>
                                <th class="px-4 py-2 text-left text-gray-300">Description</th>
                                <th class="px-4 py-2 text-left text-gray-300">Image </th>
                                <th class="px-4 py-2 text-left text-gray-300">Vidéo</th>
                                <th class="px-4 py-2 text-left text-gray-300">Date</th>
                                <th class="px-4 py-2 text-left text-gray-300">Actions</th>
                            </tr>
                        </thead>
         <tbody>
    @foreach ($articles as $article)
        <tr class="border-b border-gray-700">
            <td class="px-4 py-2 text-white align-top">{{ $article->titre }}</td>
            <td class="px-4 py-2 text-gray-200 align-top max-w-xs truncate">
                {{ Str::limit($article->description, 60) }}
            </td>
            <td class="px-4 py-2 align-top">
                @if ($article->image)
                    <div class="flex justify-center items-center" style="min-width: 120px; min-height: 80px;">
                        <img src="{{ asset('storage/' . $article->image) }}" alt="Image"
                             class="rounded shadow border border-gray-600 object-cover object-center"
                             style="width: 120px; height: 80px;">
                    </div>
                @else
                    <span class="text-gray-500 italic">Aucune image</span>
                @endif
            </td>
            <td class="px-4 py-2 align-top">
                @if ($article->video)
                    <video controls class="w-full max-h-40 my-2">
                        <source src="{{ Storage::url($article->video) }}" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture de vidéos.
                    </video>
                @else
                    <span class="text-gray-500 italic">Pas de vidéo</span>
                @endif
            </td>
            <td class="px-4 py-2 text-gray-400 align-top">
                @if ($article->created_at)
                    {{ $article->created_at->format('d/m/Y') }}
                @else
                    <span class="italic">Date inconnue</span>
                @endif
            </td>
            <td class="px-4 py-4 space-y-2">
                <!-- actions -->
            </td>
        </tr>
    @endforeach
</tbody>
                    </table>

                    <div class="mt-4">
                        {{ $articles->links() }}
                    </div>
                @else
                    <p class="text-gray-400">Aucun article trouvé.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
