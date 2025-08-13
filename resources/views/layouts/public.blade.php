<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'SRadio Salam Barcelone')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png" />

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto:wght@400;500&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: linear-gradient(90deg, #0a1931 60%, #185adb 100%);
            color: #fff;
            padding: 35px 0 15px 0;
            text-align: center;
            box-shadow: 0 2px 10px rgba(10, 25, 49, 0.12);
        }

        header h1 {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 2.5rem;
            margin: 0;
            letter-spacing: 2px;
        }

        nav {
            background: #132043;
            box-shadow: 0 2px 6px rgba(24, 90, 219, 0.04);
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
        }

        nav ul li {
            margin: 0 8px;
        }

        nav ul li a {
            display: block;
            padding: 14px 24px;
            color: #e7eaf6;
            font-weight: 500;
            font-size: 1.07rem;
            text-decoration: none;
            border-radius: 30px 30px 0 0;
            transition: background 0.2s, color 0.2s;
        }

        nav ul li.active a,
        nav ul li a:hover {
            background: linear-gradient(90deg, #185adb 60%, #0a1931 100%);
            color: #fff;
            box-shadow: 0 2px 12px rgba(24, 90, 219, 0.18);
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 0 30px 0;
        }

        .content-box {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 6px 32px rgba(24, 90, 219, 0.08);
            padding: 36px 40px 32px 40px;
            min-width: 350px;
            max-width: 700px;
            width: 80vw;
            margin: 0 auto;
            animation: fadeIn 1s;
        }

        .content-box h2 {
            font-family: 'Montserrat', Arial, sans-serif;
            color: #185adb;
            font-size: 1.6rem;
            margin-top: 0;
            margin-bottom: 12px;
            font-weight: 700;
        }

        footer {
            background: linear-gradient(90deg, #0a1931 60%, #185adb 100%);
            color: #e7eaf6;
            text-align: center;
            padding: 24px 0 10px 0;
            margin-top: auto;
            box-shadow: 0 -2px 10px rgba(10, 25, 49, 0.08);
            position: relative;
        }

        .footer-social {
            margin-bottom: 10px;
        }

        .footer-social a {
            display: inline-block;
            margin: 0 8px;
            color: #e7eaf6;
            background: #185adb;
            border-radius: 50%;
            width: 38px;
            height: 38px;
            line-height: 38px;
            font-size: 1.3rem;
            text-align: center;
            transition: background 0.2s, color 0.2s;
            text-decoration: none;
        }

        .footer-social a:hover {
            background: #fff;
            color: #185adb;
            box-shadow: 0 2px 12px rgba(24, 90, 219, 0.23);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 700px) {
            .content-box {
                padding: 20px 10px;
            }

            nav ul li a {
                padding: 10px 8px;
                font-size: 1rem;
            }
        }
    </style>
    <!-- Font Awesome CDN pour les icônes réseaux sociaux -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <header>
        <div style="display: flex; align-items: center; justify-content: center; gap: 20px;">
            <!-- Logo -->
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 50px;">

            <!-- Titre -->
            <h1 style="margin: 0;">Radio Salam España</h1>

            <!-- Icônes réseaux sociaux -->
            <div class="header-social" style="margin-left: 20px;">
                <a href="#" title="Facebook" style="color: #fff; margin: 0 8px;"><i
                        class="fab fa-facebook-f"></i></a>
                <a href="#" title="Twitter" style="color: #fff; margin: 0 8px;"><i class="fab fa-twitter"></i></a>
                <a href="#" title="Instagram" style="color: #fff; margin: 0 8px;"><i
                        class="fab fa-instagram"></i></a>
                <a href="#" title="YouTube" style="color: #fff; margin: 0 8px;"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </header>

    <nav>
        <ul>
            <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="{{ request()->routeIs('local') ? 'active' : '' }}"><a href="{{ route('local') }}">Local</a></li>
            <li class="{{ request()->routeIs('international') ? 'active' : '' }}"><a
                    href="{{ route('international') }}">Internacional</a></li>
            <li class="{{ request()->routeIs('sports') ? 'active' : '' }}"><a href="{{ route('sports') }}">Deportes</a>
            </li>
            <li class="{{ request()->routeIs('economy') ? 'active' : '' }}"><a
                    href="{{ route('economy') }}">Economía</a></li>
            <li class="{{ request()->routeIs('articles') ? 'active' : '' }}"><a
                    href="{{ route('articles') }}">Carteles</a></li>
            <li class="{{ request()->routeIs('meteo') ? 'active' : '' }}"><a href="{{ route('meteo') }}">Clima</a>
            </li>
            <li class="{{ request()->routeIs('directo') ? 'active' : '' }}"><a href="{{ route('directo') }}"> Emisión
                    en directo</a></li>
            <li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a
                    href="{{ route('contact') }}">Contacto</a></li>
        </ul>


    </nav>
    <main>
        <div class="content-box">
            @yield('content')
        </div>
    </main>
    <footer>
        <div class="footer-social">
            <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
        <div>
            © Todos los derechos reservados {{ date('Y') }}
        </div>

    </footer>
</body>

</html>
