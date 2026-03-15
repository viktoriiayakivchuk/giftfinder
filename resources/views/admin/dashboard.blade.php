@extends('layouts.layout')

@section('title', 'Адмін-панель')

@section('content')

<!-- 1. Використовуємо .admin-header (вже є в style.css) -->
<div class="admin-header">
    <h2>Ласкаво просимо до Адмін Панелі!</h2>
</div>

<!-- 2. Нова обгортка для дашборду (стилі є в style.css) -->
<div class="admin-dashboard-container">
    <p class="admin-dashboard-intro">Тут ви можете управляти усіма аспектами вашого сайту.</p>
    
    <div class="admin-dashboard-links">
        
        <!-- Картка-посилання на Повідомлення -->
        <a href="{{ route('admin.messages') }}" class="admin-card-link">
            <div class="admin-card-content">
                <h3>Повідомлення</h3>
                <p>Переглянути повідомлення від користувачів.</p>
            </div>
            <div class="admin-card-arrow">
                &rarr;
            </div>
        </a>
        
        <!-- Картка-посилання на Відгуки -->
        <a href="{{ route('admin.reviews.index') }}" class="admin-card-link">
            <div class="admin-card-content">
                <h3>Відгуки</h3>
                <p>Переглянути відгуки користувачів.</p>
            </div>
            <div class="admin-card-arrow">
                &rarr;
            </div>
        </a>

        <!-- НОВА КАРТКА для Тегів -->
        <a href="{{ route('tags.index') }}" class="admin-card-link">
            <div class="admin-card-content">
                <h3>Управління Тегами</h3>
                <p>Створювати та редагувати теги для подарунків.</p>
            </div>
            <div class="admin-card-arrow">
                &rarr;
            </div>
        </a>

        <!-- НОВА КАРТКА для Тегів -->
        <a href="{{ route('products.index') }}" class="admin-card-link">
            <div class="admin-card-content">
                <h3>Управління Подарунками</h3>
                <p>Створювати та редагувати  подарунки.</p>
            </div>
            <div class="admin-card-arrow">
                &rarr;
            </div>
        </a>

        <!-- Ви можете додати більше карток тут -->

    </div>
</div>
@endsection