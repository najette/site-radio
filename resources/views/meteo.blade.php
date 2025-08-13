@extends('layouts.public')

@section('title', 'Clima local')

@section('content')
    <h2>Clima en tu ubicación</h2>
    <div id="meteo-box" style="min-height:120px;">
        <p>Cargando el clima...</p>
    </div>

    <script>
        const apiKey = '{{ $apiKey }}';

        // Función para mostrar el clima en la página
        function mostrarClima(data) {
            if (!data || !data.weather || data.weather.length === 0) {
                document.getElementById('meteo-box').innerHTML = '<p>No se pudo obtener el clima.</p>';
                return;
            }
            let icon = data.weather[0].icon;
            let description = data.weather[0].description;
            let temp = Math.round(data.main.temp);
            let ciudad = data.name;
            let pais = data.sys.country;
            let html = `
                <div style="display:flex;align-items:center;gap:20px;">
                    <img src="https://openweathermap.org/img/wn/${icon}@2x.png" alt="Icono del clima - ${description}">
                    <div>
                        <strong style="font-size:1.4em;">${temp}°C</strong><br>
                        <span style="text-transform:capitalize;">${description}</span><br>
                        <small>${ciudad}, ${pais}</small>
                    </div>
                </div>
            `;
            document.getElementById('meteo-box').innerHTML = html;
        }

        // Función para obtener el clima desde la API de OpenWeatherMap
        function obtenerClima(lat, lon) {
            const url = `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&appid=${apiKey}&units=metric&lang=es`;
            fetch(url)
                .then(response => response.json())
                .then(data => mostrarClima(data))
                .catch(() => {
                    document.getElementById('meteo-box').innerHTML = '<p>Error al obtener el clima.</p>';
                });
        }

        // Obtener la localización del usuario y llamar a obtenerClima
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                position => {
                    obtenerClima(position.coords.latitude, position.coords.longitude);
                },
                error => {
                    document.getElementById('meteo-box').innerHTML = '<p>Localización denegada o no disponible.</p>';
                }
            );
        } else {
            document.getElementById('meteo-box').innerHTML = '<p>La geolocalización no es compatible con este navegador.</p>';
        }
    </script>
@endsection
