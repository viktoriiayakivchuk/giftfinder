@extends('layouts.layout')

@section('content')
<!-- Весь блок <style>...</style> видалено -->

<!-- Новий заголовок, такий самий, як у каталозі -->
<div class="catalog-header">
    <h2>Мої вподобані товари</h2>
</div>

@if($favorites->count() > 0)
    <!-- Використовуємо ту саму "Pinterest" сітку -->
    <div class="product-grid">
        @foreach ($favorites as $product)
            <div class="product-card">
                
                <!-- Кнопка "Вподобане" (вже буде червоною) -->
                @auth
                    <button 
                        class="favorite-btn favorited" 
                        data-product-id="{{ $product->id }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </button>
                @endauth

                <a href="{{ url('/catalog/' . $product->id) }}" class="product-card-link">
                    <div class="product-card-image">
                        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-card-details">
                        <h3 class="product-card-title">{{ $product->name }}</h3>
                        <p class="product-card-price">{{ $product->price }} грн</p>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@else
    <!-- Новий клас для повідомлення "Немає товарів" -->
    <div class="no-products-message">
        <p>У вас поки немає вподобаних товарів.</p>
        <a href="{{ route('catalog') }}" class="btn-primary">Перейти до каталогу</a>
    </div>
@endif
</div>
@endsection
