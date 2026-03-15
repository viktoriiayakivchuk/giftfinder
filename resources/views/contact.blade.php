@extends('layouts.layout')

<!-- Змінено 'GiftFinder' на 'GiftMatch' та 'Зв'язатися' на 'Зв'яжіться' -->
@section('title', 'Зв\'яжіться з нами | GiftMatch') 

@section('content')
    <!-- Весь блок <style>...</style> видалено -->
    <div class="contact-container">
        <h2>Зв'яжіться з нами</h2>
        <p class="contact-description">Маєте питання? Заповніть форму нижче, і ми зв'яжемося з вами найближчим часом.</p>

        @if(session('success'))
            <!-- Новий клас для повідомлення про успіх -->
            <div class="form-success-message">
                {{ session('success') }}
            </div>
        @endif

        <!-- Використовуємо наш стандартний клас .form-layout для стилізації -->
        <form action="{{ url('/contact') }}" method="POST" class="form-layout">
            @csrf
            <div class="form-group">
                <label for="name">Ваше ім'я</label>
                <input type="text" id="name" name="name" required placeholder="Введіть своє ім'я">
            </div>
            <div class="form-group">
                <label for="email">Електронна пошта</label>
                <input type="email" id="email" name="email" required placeholder="Введіть свою електронну пошту">
            </div>
            <div class="form-group">
                <label for="subject">Тема</label>
                <input type="text" id="subject" name="subject" required placeholder="Тема вашого запиту">
            </div>
            <div class="form-group">
                <label for="message">Повідомлення</label>
                <textarea id="message" name="message" required placeholder="Напишіть ваше повідомлення" rows="6"></textarea>
            </div>
            <!-- Новий клас для кнопки -->
            <button type="submit" class="btn-submit">Відправити повідомлення</button>
        </form>
    </div>
@endsection