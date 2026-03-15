@extends('layouts.layout')

@section('title', 'Редагувати тег')

@section('content')

<div class="admin-header">
    <h2>Редагувати тег: {{ $tag->name }}</h2>
    <a href="{{ route('tags.index') }}" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        До списку тегів
    </a>
</div>

<!-- Та сама форма, що й для "create" -->
<div class="admin-form-container">
    <form action="{{ route('tags.update', $tag->id) }}" method="POST" class="form-layout">
        @csrf
        @method('PUT') <!-- Важливо для оновлення -->
        
        <div class="form-group">
            <label for="name">Назва тегу</label>
            <input type="text" id="name" name="name" class="@error('name') is-invalid @enderror" value="{{ old('name', $tag->name) }}" required>
            
            @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        
        <div class="form-group-submit">
            <button type="submit" class="btn-submit">Оновити тег</button>
        </div>
    </form>
</div>
@endsection