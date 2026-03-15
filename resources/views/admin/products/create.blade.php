@extends('layouts.layout')

@section('title', 'Створити подарунок')

@section('content')

<div class="admin-header">
    <h2>Створити новий подарунок</h2>
    <a href="{{ route('products.index') }}" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Назад до списку
    </a>
</div>

<!-- Використовуємо .admin-form-container (вже є в style.css) -->
<div class="admin-form-container">
    
    <!-- Помилки валідації -->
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

    <!-- Важливо: enctype="multipart/form-data" для завантаження файлів -->
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="form-layout">
        @csrf

        <!-- Назва -->
        <div class="form-group">
            <label for="name">Назва подарунку</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        </div>

        <!-- Опис -->
        <div class="form-group">
            <label for="description">Опис</label>
            <textarea name="description" id="description" rows="5" required>{{ old('description') }}</textarea>
        </div>

        <!-- Ціна -->
        <div class="form-group">
            <label for="price">Ціна (в грн)</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}" required>
        </div>

        <!-- Категорія -->
        <div class="form-group">
            <label for="category_id">Категорія</label>
            <select name="category_id" id="category_id" required>
                <option value="" disabled selected>-- Виберіть категорію --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Зображення -->
        <div class="form-group">
            <label for="image">Фото подарунку</label>
            <input type="file" name="image" id="image" class="form-control-file">
        </div>

        <!-- ***** НАШЕ НОВЕ ПОЛЕ: ТЕГИ ***** -->
        <div class="form-group">
            <label>Теги (для опитування)</label>
            <div class="tag-checkbox-group">
                @foreach($tags as $tag)
                    <div class="tag-checkbox-item">
                        <input type="checkbox" name="tags[]" id="tag-{{ $tag->id }}" value="{{ $tag->id }}" 
                            {{ (is_array(old('tags')) && in_array($tag->id, old('tags'))) ? 'checked' : '' }}>
                        <label for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>
        <!-- ********************************* -->

        <!-- Кнопка -->
        <div class="form-group-submit">
            <button type="submit" class="btn-submit">Створити подарунок</button>
        </div>

    </form>
</div>

@endsection
