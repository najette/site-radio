<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            Ajouter un article
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-300 mb-1">Titre</label>
                        <input type="text" name="titre" class="w-full rounded p-2 bg-gray-700 text-black" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-300 mb-1">Description</label>
                        <textarea name="description" class="w-full rounded p-2 bg-gray-700 text-black" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-300 mb-1">Image (optionnelle)</label>
                        <input type="file" name="image" class="w-full text-gray-300">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-300 mb-1">Vidéo (lien, optionnel)</label>
                        <input type="file" name="video"  class="w-full rounded p-2 bg-gray-700 text-black">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        Enregistrer
                    </button>
                    <a href="{{ route('articles.index') }}" class="ml-4 text-gray-400 hover:text-white">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
