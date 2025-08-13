@extends('layouts.public')

@section('title', 'Accueil')

@section('content')
    <h2 class="mb-6 text-2xl font-bold text-blue-900">Todos los carteles</h2>
    @if($articles->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
                <div class="border rounded-xl p-4 bg-white shadow hover:shadow-lg transition">
                    <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $article->titre }}</h3>
                    <p class="text-gray-700 mb-2">{{ Str::limit($article->description, 120) }}</p>
                    @if($article->image)
                        <div class="flex justify-center items-center my-3">
                            <img src="{{ asset('storage/'.$article->image) }}"
                                 alt="{{ $article->titre }}"
                                 class="rounded-lg shadow border border-gray-200 object-cover object-center"
                                 style="max-width:100%; height:auto; margin-bottom:10px;">
                        </div>
                    @endif

                    <div class="text-xs text-gray-500 mt-2">Publicado el {{ $article->created_at ? $article->created_at->format('d/m/Y') : 'Fecha desconocida' }}</div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">

        </div>
    @else
        <p class="text-gray-500">No hay carteles por el momento.</p>
    @endif
@endsection
