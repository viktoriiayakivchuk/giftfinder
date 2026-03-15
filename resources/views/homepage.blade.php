@extends('layouts.layout')

@section('title', 'Головна | GiftMatch') <!-- Змінено -->

@section('content')
    <!-- Вся ваша HTML-структура збережена -->
    <div style="text-align: center;"> <!-- Додана обгортка для центрування -->
        <h1 class="hero">Знайди ідеальний подарунок!</h1>
        <p>Обирай серед безлічі варіантів для будь-якої нагоди.</p>
        <p>Тут ви можете переглядати ідеї для подарунків та бачити їх приблизну ціну</p>
        <a href="{{ route('catalog') }}">
            <button class="cta-button">Переглянути каталог</button>
        </a>
    </div>

        <!-- 2. Секція "Підбір Подарунку" (CTA) - НОВИЙ БЛОК -->
    <div class="survey-cta-section">
        <div class="survey-cta-content">
            <h2>Не знаєш, що обрати?</h2>
            <p>Дозволь нашому Майстру підбору допомогти! Відповіси на 3 простих питання, і ми знайдемо ідеальний варіант.</p>
        </div>
        <div class="survey-cta-action">
            <!-- Посилання на сторінку опитування, яку ми створили -->
            <a href="{{ route('survey.index') }}" class="btn-primary hero-cta">Почати підбір</a>
        </div>
    </div>

    <!-- Обгортка для секції відгуків -->
    <div class="reviews-section-wrapper">
        <button id="show-review-form" class="review-button">Додати відгук</button>

        <div id="review-form" style="display: none;">
            <!-- Я додам класи .form-group та .btn-submit, щоб стилі застосувалися -->
            <div class="form-group">
                <label for="name">Ваше ім'я</label>
                <input type="text" id="name" placeholder="Ваше ім'я" required value="{{ auth()->user()->name ?? '' }}">
            </div>
            <div class="form-group">
                <label for="review">Ваш відгук</label>
                <textarea id="review" placeholder="Ваш відгук" required></textarea>
            </div>
            <button id="submit-review" class="btn-submit">Надіслати</button>
        </div>

        <div id="reviews">
            <!-- Сюди JS вставляє .review-item -->
        </div>
    </div>
@endsection

@section('scripts')
<!-- ВАШ JS ПЕРЕМІЩЕНО СЮДИ І ВИПРАВЛЕНО -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Елементи форми
    const reviewForm = document.getElementById('review-form');
    const nameInput = document.getElementById('name');
    const reviewInput = document.getElementById('review');
    
    document.getElementById('show-review-form').addEventListener('click', function() {
        reviewForm.style.display = 'block';
        this.style.display = 'none'; // Ховаємо кнопку "Додати"
    });

    document.getElementById('submit-review').addEventListener('click', function() {
        let name = nameInput.value;
        let review = reviewInput.value;

        // Валідація
        if (!name || !review) {
            if (!name) nameInput.style.borderColor = 'red';
            if (!review) reviewInput.style.borderColor = 'red';
            return;
        }
        nameInput.style.borderColor = '';
        reviewInput.style.borderColor = '';


        // ВИПРАВЛЕНО: Використовуємо url() замість роута, і правильний CSRF
        fetch('{{ url('/reviews') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ name, review })
        }).then(response => response.json()).then(data => {
            alert(data.message);     // ЗБЕРЕЖЕНО alert()
            location.reload();   // ЗБЕРЕЖЕНО location.reload()
        });
    });

    // ВИПРАВЛЕНО: Використовуємо url()
    fetch('{{ url('/reviews') }}')
    .then(response => response.json())
    .then(data => {
        let reviewContainer = document.getElementById('reviews');
        
        if (data.length === 0) {
            reviewContainer.innerHTML = '<p style="text-align: center; color: var(--color-text-light);">Відгуків поки що немає. Будьте першим!</p>';
            return;
        }
        
        data.forEach(review => {
            let reviewItem = document.createElement('div');
            reviewItem.classList.add('review-item'); // ВАШ КЛАС
            reviewItem.innerHTML = `
                <div class="review-header">
                    <strong>${review.name}</strong>
                </div>
                <div class="review-content">
                    "${review.review}"
                </div>
            `;
            reviewContainer.appendChild(reviewItem);
        });
    });

});
</script>
@endsection