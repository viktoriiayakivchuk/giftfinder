@extends('layouts.layout')

@section('title', 'Редагувати подарунок')

@section('content')

<div class="admin-header">
    <h2>Редагувати подарунок: {{ $product->name }}</h2>
    <a href="{{ route('products.index') }}" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Назад до списку
    </a>
</div>

<div class="admin-form-container">
    
    @if ($errors->any())
        <div class="alert-danger">
            <strong>Ой!</strong> Виникли деякі проблеми з вашим вводом.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="form-layout">
        @csrf
        @method('PUT') <!-- Метод PUT для оновлення -->

        <!-- Назва -->
        <div class="form-group">
            <label for="name">Назва подарунку</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <!-- Опис -->
        <div class="form-group">
            <label for="description">Опис</label>
            <textarea name="description" id="description" rows="5" required>{{ old('description', $product->description) }}</textarea>
        </div>

        <!-- Ціна -->
        <div class="form-group">
            <label for="price">Ціна (в грн)</label>
            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required>
        </div>

        <!-- Категорія -->
        <div class="form-group">
            <label for="category_id">Категорія</label>
            <select name="category_id" id="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Зображення -->
        <div class="form-group">
            <label for="image">Нове фото (залиште пустим, щоб не змінювати)</label>
            <input type="file" name="image" id="image" class="form-control-file">
            @if($product->image)
                <div style="margin-top: 10px;">
                    <small>Поточне фото:</small><br>
                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" height="100">
                </div>
            @endif
        </div>

        <!-- ***** НАШЕ ПОЛЕ: ТЕГИ (з вибраними) ***** -->
        <div class="form-group">
            <label>Теги (для опитування)</label>
            <div class="tag-checkbox-group">
                @php
                    // Отримуємо масив ID тегів, які вже є у продукту
                    $productTagIds = old('tags', $product->tags->pluck('id'));
                @endphp
                @foreach($tags as $tag)
                    <div class="tag-checkbox-item">
                        <input type="checkbox" name="tags[]" id="tag-{{ $tag->id }}" value="{{ $tag->id }}"
                            {{ $productTagIds->contains($tag->id) ? 'checked' : '' }}>
                        <label for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>
        <!-- **************************************** -->

        <!-- Кнопка -->
        <div class="form-group-submit">
            <button type="submit" class="btn-submit">Оновити подарунок</button>
        </div>

    </form>
</div>

@endsection
