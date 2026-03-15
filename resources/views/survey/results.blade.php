@extends('layouts.layout')

@section('title', 'Результати підбору')

@section('content')

<!-- 1. З (в. -->
<div class="catalog-header">
    <h2>Ось що ми знайшли для "{{ $category->name }}"</h2>
    @if($products->count() > 0)
        <p>На основі ваших відповідей (@if($tags_count > 0) {{ $tags_count }} тег(и) @endif та бюджет), ми вважаємо, що це найкращі варіанти.</p>
    @else
        <p>На жаль, на основі ваших відповідей ми нічого не знайшли. Спробуйте змінити критерії.</p>
    @endif
    <a href="{{ route('survey.index') }}" class="btn-back" style="margin-top: 1rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Пройти опитування ще раз
    </a>
</div>

<!-- 2. В (в. -->
@if($products->count() > 0)
    <div class="product-grid">
        @foreach ($products as $product)
            <div class="product-card">
                
                <!-- К. -->
                @auth
                    <button 
                        class="favorite-btn {{ auth()->user()->favorites->contains($product) ? 'favorited' : '' }}" 
                        data-product-id="{{ $product->id }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </button>
                @endauth

                <!-- П. -->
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
    <!-- П. -->
    <div class="no-products-message">
        <p>Спробуйте розширити бюджет або обрати менше тегів.</p>
        <a href="{{ route('catalog') }}" class="btn-primary">Переглянути весь каталог</a>
    </div>
@endif

@endsection
