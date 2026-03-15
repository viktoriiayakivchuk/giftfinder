<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Міняємо назву -->
    <title>@yield('title', 'GiftMatch')</title>
    
    <!-- Підключаємо нові шрифти (Lora + Nunito) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    
    <!-- Підключаємо наш головний файл стилів -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<header>
    <!-- Змінюємо назву/логотип -->
    <div class="site-logo">
        <a href="{{ url('/') }}">
            <!-- Припускаємо, що лого в public/images/logo.svg (або .png) -->
            <img src="{{ asset('images/logo.png') }}" alt="GiftMatch Logo">
            <span>GiftMatch</span>
        </a>
    </div>
    <nav class="navbar">
        <div class="navbar-container">
            <ul class="menu">
                <li><a href="{{ url('/') }}">Головна</a></li>
                <li class="dropdown">
                    <a href="{{ route('catalog') }}">Каталог</a> 
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('catalog.women') }}">Жінки</a></li>
                        <li><a href="{{ route('catalog.men') }}">Чоловіки</a></li>
                        <li><a href="{{ route('catalog.kids') }}">Діти</a></li>
                        <li><a href="{{ route('catalog.uni') }}">Універсальні</a></li>
                    </ul>
                </li>
                <li><a href="{{ url('/about') }}">Про нас</a></li>
                <li><a href="{{ url('/contact') }}">Контакти</a></li>
            </ul>
            <div class="auth-links">
                @if(auth()->check())
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ url('/dashboard') }}" class="auth-link auth-link-secondary">Адмін-панель</a>
                    @else
                        <a href="{{ url('/profile') }}" class="auth-link auth-link-secondary">Вподобане</a>
                    @endif
                    <a href="{{ route('logout') }}" class="auth-link"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Вийти
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @else
                    <!-- Додаємо класи для стилізації кнопок -->
                    <a href="{{ url('/login') }}" class="auth-link auth-link-secondary">Вхід</a>
                    <a href="{{ url('/register') }}" class="auth-link auth-link-primary">Реєстрація</a>
                @endif
            </div>
        </div>
    </nav>
</header>

    <!-- Клас .container-main для стилізації відступів -->
    <main class="container-main">
        @yield('content')
    </main>

    <!-- Оновлюємо футер -->
    <footer>
        <p>&copy; {{ date('Y') }} GiftMatch. Створено командою GiftMatch.</p>
        <!-- Можна повернути, якщо потрібно
        <p><a href="#">Політика конфіденційності</a> | <a href="#">Умови використання</a></p>
        -->
    </footer>
    
    <!-- Переконуємося, що скрипт підключено -->
    <script src="{{ asset('js/favorites.js') }}"></script>
    @yield('scripts')
</body>
</html>
