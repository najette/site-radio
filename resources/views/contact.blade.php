@extends('layouts.public')

@section('title', 'Contáctanos')

@section('content')
    <h2>Contáctanos</h2>
    <p>¿Tienes alguna pregunta, sugerencia o necesitas ayuda? Completa el formulario a continuación y te responderemos rápidamente.</p>

    <form id="contactForm" action="{{ route('contact.send') }}" method="POST" style="max-width:600px; margin-top:30px;">
        @csrf

        <div style="margin-bottom:15px;">
            <label for="name" style="display:block; font-weight:600; margin-bottom:5px;">Nombre completo <span style="color:red;">*</span></label>
            <input type="text" id="name" name="name" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="email" style="display:block; font-weight:600; margin-bottom:5px;">Correo electrónico <span style="color:red;">*</span></label>
            <input type="email" id="email" name="email" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="subject" style="display:block; font-weight:600; margin-bottom:5px;">Asunto</label>
            <input type="text" id="subject" name="subject" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;">
        </div>

        <div style="margin-bottom:20px;">
            <label for="message" style="display:block; font-weight:600; margin-bottom:5px;">Mensaje <span style="color:red;">*</span></label>
            <textarea id="message" name="message" rows="6" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc; resize:vertical;"></textarea>
        </div>

        <button type="submit" style="background:#185adb; color:#fff; padding:12px 25px; border:none; border-radius:30px; font-weight:700; cursor:pointer; transition: background 0.3s;">
            Enviar
        </button>
    </form>

    <script>
        // Validación simple del lado cliente
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const name = document.getElementById('name').value.trim();
            const message = document.getElementById('message').value.trim();

            if (!name || !email || !message) {
                e.preventDefault();
                alert('Por favor, rellena todos los campos obligatorios.');
                return;
            }

            // Verificación simple del email
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                e.preventDefault();
                alert('Por favor, ingresa una dirección de correo electrónico válida.');
            }
        });
    </script>
@endsection
