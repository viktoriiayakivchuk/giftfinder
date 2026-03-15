@extends('layouts.layout')

@section('title', 'Вхід')

<!-- Підключаємо окремий auth.css -->
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')
<div class="auth-container">
    <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf
        
        <h2>Вхід</h2>

        <!-- Поле Email -->
        <div class="form-group">
            <label for="email">Email Адреса</label>
            <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="example@gmail.com">
            
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Поле Пароль -->
        <div class="form-group">
            <label for="password">Пароль</label>
            <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
            
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Запам'ятати мене -->
        <div class="form-group-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">
                {{ __('Запам\'ятати мене') }}
            </label>
        </div>

        <!-- Кнопка та посилання -->
        <div class="form-group-submit">
            <button type="submit" class="btn-submit">
                {{ __('Увійти') }}
            </button>
            
        </div>

    </form>
</div>
@endsection