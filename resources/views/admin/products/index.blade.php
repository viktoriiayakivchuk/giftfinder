@extends('layouts.layout')

@section('title', 'Управління подарунками')

@section('content')

<!-- 1. Заголовок та кнопка "Створити" -->
<div class="admin-header">
    <h2>Адмін-панель: Подарунки</h2>
    <!-- Використовуємо .btn-primary (вже є в style.css) -->
    <a href="{{ route('products.create') }}" class="btn-primary">Створити подарунок</a>
</div>

<!-- Повідомлення про успіх -->
@if(session('success'))
    <div class="form-success-message">
        {{ session('success') }}
    </div>
@endif

<!-- 2. Таблиця продуктів -->
<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Фото</th>
                <th>Назва</th>
                <th>Категорія</th>
                <th>Теги</th>
                <th>Ціна</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>
                        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="admin-table-img">
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td>
                        <!-- Відображаємо теги як "пігулки" -->
                        <div class="tag-pill-container">
                            @foreach($product->tags as $tag)
                                <span class="tag-pill">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>{{ $product->price }} грн</td>
                    <td>
                        <div class="admin-actions">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn-edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L18.5 2.5z"></path></svg>
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <!-- Використовуємо .btn-delete (вже є в style.css) -->
                                <button type="submit" class="btn-delete" onclick="return confirm('Ви впевнені, що хочете видалити цей продукт?')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Подарунків ще не додано.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
