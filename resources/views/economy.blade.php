@extends('layouts.public')

@section('title', 'Noticias económicas en español')

@section('content')
    <h2>Últimas noticias económicas en español</h2>
    <div id="economic-news" style="min-height: 150px;">
        <p>Cargando noticias...</p>
    </div>

    <script>
        const apiKey = '{{ $newsApiKey }}';

        async function fetchEconomicNews() {
            try {
                const response = await fetch(`http://api.mediastack.com/v1/news?access_key=${apiKey}&languages=es&categories=business&limit=10`);
                const data = await response.json();

                if (!data.data || data.data.length === 0) {
                    document.getElementById('economic-news').innerHTML = '<p>No se encontraron noticias económicas.</p>';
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

                document.getElementById('economic-news').innerHTML = html;

            } catch (error) {
                console.error(error);
                document.getElementById('economic-news').innerHTML = '<p>Error al cargar las noticias económicas.</p>';
            }
        }

        fetchEconomicNews();
    </script>
@endsection
