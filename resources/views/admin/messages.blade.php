@extends('layouts.layout')

@section('title', 'Повідомлення - Адмін-панель')

@section('content')

<!-- 1. Використовуємо .admin-header, який вже є в стилях -->
<div class="admin-header">
    <h2>Адмін-панель: Повідомлення</h2>
    <!-- Кнопка "Назад" тепер частина заголовку -->
    <a href="{{ route('admin.dashboard') }}" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Назад до дашборду
    </a>
</div>

<!-- 2. Використовуємо .admin-table-container, який вже є в стилях -->
<div class="admin-table-container">
    
    <!-- 3. Використовуємо .admin-table, який вже є в стилях -->
    <table class="admin-table">
            <thead>
                <tr>
                    <th>Ім'я</th>
                    <th>Email</th>
                    <th>Повідомлення</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $message)
                <tr>
                    <td>{{ $message->name }}</td>
                    <td>{{ $message->email }}</td>
                    <td>{{ $message->message }}</td>
                    <td>{{ $message->created_at }}</td>
                </tr>
                @endforeach
            </tbody>
    </table>
</div>
@endsection