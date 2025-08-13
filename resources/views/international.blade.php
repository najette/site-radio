@extends('layouts.public')

@section('title', 'Noticias Internacionales')

@section('content')
    <h2>Últimas noticias internacionales</h2>
    <div id="international-news" style="min-height: 150px;">
        <p>Cargando noticias...</p>
    </div>

    <script>
        const apiKey = '{{ $newsApiKey }}';

        async function fetchInternationalNews() {
            try {
                const response = await fetch(`http://api.mediastack.com/v1/news?access_key=${apiKey}&languages=fr&countries=fr&limit=10`);
                const data = await response.json();

                if (!data.data || data.data.length === 0) {
                    document.getElementById('international-news').innerHTML = '<p>No se encontraron noticias.</p>';
                    return;
                }

                let html = '<ul style="list-style:none; padding:0;">';
                data.data.forEach(article => {
                    html += `
                        <li style="margin-bottom:20px; border-bottom:1px solid #ddd; padding-bottom:15px;">
                            ${article.image ? `<img src="${article.image}" alt="Imagen" style="max-width:100%; height:auto; margin-bottom:10px;">` : ''}
                            <a href="${article.url}" target="_blank" style="font-weight:bold; color:#185adb;">
                                ${article.title}
                            </a>
                            <p>${article.description || ''}</p>
                            <small style="color:#666;">Fuente: ${article.source}</small>
                        </li>
                    `;
                });
                html += '</ul>';

                document.getElementById('international-news').innerHTML = html;

            } catch (error) {
                console.error(error);
                document.getElementById('international-news').innerHTML = '<p>Error al cargar las noticias.</p>';
            }
        }

        fetchInternationalNews();
    </script>
@endsection
