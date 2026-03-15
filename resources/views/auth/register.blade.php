@extends('layouts.layout')

@section('title', 'Реєстрація')

<!-- Підключаємо окремий auth.css -->
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')
<div class="auth-container">
    <form class="auth-form" method="POST" action="{{ route('register') }}">
        @csrf

        <h2>Реєстрація</h2>

        <!-- Поле Ім'я -->
        <div class="form-group">
            <label for="name">Ім'я</label>
            <input id="name" type="text" class="@error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Ваше ім'я">
            
            @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Поле Email -->
        <div class="form-group">
            <label for="email">Email Адреса</label>
            <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="example@gmail.com">
            
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Поле Пароль -->
        <div class="form-group">
            <label for="password">Пароль</label>
            <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Мінімум 8 символів">
            
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Поле Підтвердження Паролю -->
        <div class="form-group">
            <label for="password-confirm">Підтвердіть Пароль</label>
            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Повторіть пароль">
        </div>

        <!-- Кнопка -->
        <div class="form-group-submit">
            <button type="submit" class="btn-submit">
                {{ __('Зареєструватися') }}
            </button>
        </div>

    </form>
</div>
@endsection
