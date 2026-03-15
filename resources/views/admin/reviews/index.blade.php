@extends('layouts.layout')

@section('title', 'Відгуки - Адмін-панель')

@section('content')

<div class="admin-header">
    <h2>Адмін-панель: Відгуки</h2>
    <a href="{{ route('admin.dashboard') }}" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Назад до Дашборду
    </a>
</div>

@if(session('success'))
    <!-- Використовуємо наш стилізований 'success-message' -->
    <div class="form-success-message">
        {{ session('success') }}
    </div>
@endif

<div class="admin-table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Ім'я</th>
                <th>Відгук</th>
                <th>Дія</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->name }}</td>
                    <td>{{ $review->review }}</td>
                    <td>
                        <!-- Прибрано onsubmit="confirm(...)" -->
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Видалити</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Відгуків поки немає.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection