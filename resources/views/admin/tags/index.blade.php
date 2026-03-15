@extends('layouts.layout')

@section('title', 'Управління тегами')

@section('content')

<!-- 1. Заголовок та кнопка "Створити" -->
<div class="admin-header">
    <h2>Адмін-панель: Теги</h2>
    <!-- Кнопка "Назад" та "Створити" -->
    <div>
        <a href="{{ route('admin.dashboard') }}" class="btn-back" style="margin-bottom: 0;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            До дашборду
        </a>
        <!-- .btn-primary вже є у вашому style.css -->
        <a href="{{ route('tags.create') }}" class="btn-primary" style="margin-bottom: 0;">Створити новий тег</a>
    </div>
</div>

<!-- Повідомлення про успіх -->
@if (session('success'))
    <div class="form-success-message">
        {{ session('success') }}
    </div>
@endif

<!-- 2. Використовуємо .admin-table-container, який вже є в стилях -->
<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Назва тегу</th>
                <th style="width: 200px;">Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tags as $tag)
            <tr>
                <td>{{ $tag->id }}</td>
                <td>{{ $tag->name }}</td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <!-- Кнопка "Редагувати" (новий стиль .btn-edit) -->
                        <a href="{{ route('tags.edit', $tag->id) }}" class="btn-edit">Редагувати</a>
                        
                        <!-- Кнопка "Видалити" (.btn-delete вже є в стилях) -->
                        <form action="{{ route('tags.destroy', $tag->id) }}" method="POST" onsubmit="return confirm('Ви впевнені?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Видалити</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Тегів ще немає.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
