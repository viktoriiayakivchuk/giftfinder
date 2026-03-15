@extends('layouts.layout')

@section('title', 'Про нас | GiftMatch')

@section('content')
    <!-- Всі стилі перенесено в style.css -->
    <div class="about-container">
        <h1 class="about-title">Про нас</h1>
        
        <div class="about-section history">
            <h2>Наша історія</h2>
            <!-- Змінено -->
            <p>GiftMatch було створено з метою спростити процес вибору подарунків для будь-якої події. Ми почали свою подорож, прагнучи допомогти людям знаходити ідеальні подарунки для своїх близьких. Зараз ми пропонуємо найкращі рішення для кожної ситуації — від свят до корпоративів!</p>
        </div>

        <div class="about-section mission">
            <h2>Наша місія</h2>
            <p>Наша місія — зробити кожен подарунок особливим, щоб кожен момент був запам'ятовуваний. Ми прагнемо бути лідером у галузі онлайн-торгівлі подарунками, пропонуючи тільки найкращі варіанти для кожного клієнта.</p>
        </div>

        <!-- ОНОВЛЕНИЙ БЛОК "НАША КОМАНДА" ЗГІДНО З PDF -->
        <div class="about-section team">
            <h2>Наша команда</h2>
            
            <!-- НОВА ОБГОРТКА ДЛЯ СІТКИ 2x2 -->
            <div class="team-grid-container">
                <div class="team-member">
                    <!-- Вам потрібно буде завантажити це фото в /public/images/ -->
                    <img src="{{ asset('images/team-volodymyr.jpg') }}" alt="Фуфалько Володимир">
                    <p>
                        <strong>Фуфалько Володимир</strong><br>
                        Tech Lead
                    </p>
                </div>
                
                <div class="team-member">
                    <!-- Вам потрібно буде завантажити це фото в /public/images/ -->
                    <img src="{{ asset('images/team-nadiia.jpg') }}" alt="Стельмах Надія">
                    <p>
                        <strong>Стельмах Надія</strong><br>
                        Project & Product Manager
                    </p>
                </div>

                <div class="team-member">
                    <!-- Вам потрібно буде завантажити це фото в /public/images/ -->
                    <img src="{{ asset('images/team-viktoriia.jpg') }}" alt="Яківчук Вікторія">
                    <p>
                        <strong>Яківчук Вікторія</strong><br>
                        Lead Developer
                    </p>
                </div>

                <div class="team-member">
                    <!-- Вам потрібно буде завантажити це фото в /public/images/ -->
                    <img src="{{ asset('images/team-andrii.jpg') }}" alt="Олійник Андрій">
                    <p>
                        <strong>Олійник Андрій</strong><br>
                        Chief Design Officer
                    </p>
                </div>
            </div>
            <!-- КІНЕЦЬ ОБГОРТКИ СІТКИ -->

        </div>
        <!-- КІНЕЦЬ ОНОВЛЕНОГО БЛОКУ -->

        <div class="about-section testimonials">
            <h2>Відгуки</h2>
            <!-- Змінено -->
            <p>"GiftMatch допоміг мені знайти ідеальний подарунок для моєї дружини! Дуже зручний сайт і чудовий вибір!" — Олександр</p>
        </div>

        <div class="about-section contact">
            <h2>Зв'язатися з нами</h2>
            <p>Ми завжди готові відповісти на ваші запитання. <a href="{{ url('/contact') }}" class="btn-contact">Напишіть нам</a>, і ми обов'язково вам допоможемо!</p>
        </div>
    </div>
@endsection