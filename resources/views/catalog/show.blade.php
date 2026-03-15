@extends('layouts.layout')

@section('content')
<!-- Весь блок <style>...</style> видалено. Всі стилі тепер у style.css -->

<div class="product-page-wrapper">
    <!-- Кнопка "Назад" тепер має клас .btn-back -->
    <a href="{{ url()->previous() }}" class="btn-back">
        <!-- Іконка для "назад" -->
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Назад до каталогу
    </a>

    <!-- Нова структура для сторінки продукту -->
    <div class="product-page-container">
        
        <!-- Колонка 1: Зображення -->
        <div class="product-page-image">
            <!-- Використовуємо asset() замість URL::to('/') -->
            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
        </div>
        
        <!-- Колонка 2: Деталі -->
        <div class="product-page-details">
            <h2 class="product-page-title">{{ $product->name }}</h2>
            <p class="product-page-price">{{ $product->price }} грн</p>
            
            <div class="product-page-description">
                <h3>Опис товару</h3>
                <p>{{ $product->description }}</p>
            </div>
            
            @auth
                <button 
                    class="favorite-btn {{ $product->is_favorite ? 'favorited' : '' }}" 
                    data-product-id="{{ $product->id }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </button>
            @endauth
        </div>
        
    </div>
</div>
@endsection
