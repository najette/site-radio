@extends('layouts.public')

@section('title', 'Emisión en directo')

@section('content')
    <h2 class="text-xl font-bold mb-4">Emisión en directo</h2>

    <div class="mb-6">
        <p>Escucha Radio Salam en directo ahora mismo:</p>

        <!-- Audio en direct -->
        <audio controls autoplay>
            <source src="https://ton-stream-url.com/stream.mp3" type="audio/mpeg">
            Tu navegador no admite la reproducción de audio.
        </audio>
    </div>

    <div class="mb-6">
        <p>O mira nuestra emisión en vídeo:</p>

        <!-- Vidéo en direct via iframe YouTube, Facebook ou autre -->
        <div class="aspect-w-16 aspect-h-9">
            <iframe
                src="https://www.youtube.com/embed/TON_LIEN?autoplay=1"
                frameborder="0"
                allow="autoplay; encrypted-media"
                allowfullscreen
                class="w-full h-64 rounded shadow"
            ></iframe>
        </div>
    </div>
@endsection
