<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GiftMatch') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <!-- Додаємо затишні шрифти: Lora (для заголовків) та Nunito (для тексту) -->
    <link href="https://fonts.bunny.net/css?family=lora:400,700|nunito:400,600" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Нові стилі для "Світлого, затишного" вигляду -->
    <style>
        /* Імпорт шрифтів */
        @import url('https://fonts.bunny.net/css?family=lora:400,700|nunito:400,600');

        body {
            /* Теплий, світлий фон замість чорного */
            background-color: #FAF7F2 !important;
            font-family: 'Nunito', sans-serif;
            color: #333;
        }
        #app {
            /* Прибираємо темний фон, якщо він був тут */
            background: none;
        }
        /* Налаштування хедера (він вже білий, це добре) */
        .navbar {
            border-bottom: 1px solid #EFEFEF;
        }
        .navbar-brand img {
            height: 30px; /* Налаштуйте висоту лого */
            margin-right: 10px;
        }
        .navbar-brand {
            font-family: 'Lora', serif;
            font-weight: 700;
            font-size: 1.25rem;
            color: #222 !important;
        }
        /* Робимо картку логіну "затишною" */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            background-color: #FFFFFF;
        }
        .card-header {
            font-family: 'Lora', serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: #333;
            background-color: transparent;
            border-bottom: none;
            text-align: center;
            padding-top: 1.5rem;
        }
        /* Стилізація полів вводу */
        .form-control {
            border-radius: 8px;
            background-color: #F9F9F9;
            border: 1px solid #EEE;
            padding: 0.75rem 1rem;
        }
        .form-control:focus {
            background-color: #FFFFFF;
            border-color: #A0B59E; /* Акцентний колір (приглушений зелений) */
            box-shadow: none;
        }
        /* Новий стиль для кнопок (замість рожевого) */
        .btn-primary {
            /* "Еко" зелений колір */
            background-color: #4A5A49; 
            border-color: #4A5A49;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #3A4739;
            border-color: #3A4739;
        }
        .btn-link {
            color: #4A5A49;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <!-- Додаємо Логотип + Назву -->
                <a class="navbar-brand" href="{{ url('/') }}">
                    <!-- Припускаємо, що лого в public/images/logo.svg (або .png) -->
                    <img src="{{ asset('images/logo.png') }}" alt="GiftMatch Logo">
                    GiftMatch
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <!-- Можна додати посилання, якщо треба -->
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Вхід') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Реєстрація') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Вийти') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

        <!-- Додаємо наш новий футер для узгодженості -->
        <footer style="text-align: center; padding: 2rem; margin-top: 3rem; color: #888; background-color: #F1EFEA;">
            <p>&copy; {{ date('Y') }} GiftMatch. Створено командою GiftMatch.</p>
        </footer>
    </div>
</body>
</html>
