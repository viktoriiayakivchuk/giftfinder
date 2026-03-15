@extends('layouts.layout')

@section('title', 'Підбір подарунку')

@section('content')
<!-- К. -->
<div classs="admin-form-container" style="max-width: 800px;">
    
    <div class="admin-header" style="text-align: center; display: block; margin-bottom: 2rem;">
        <h2>Майстер підбору подарунків</h2>
        <p style="font-size: 1.1rem; color: var(--color-text-light);">Відповіси на 3 питання, і ми знайдемо найкращий варіант!</p>
    </div>

    <!-- В. -->
    <form action="{{ route('survey.results') }}" method="POST" id="survey-form" class="form-layout">
        @csrf

        <!-- К. (JavaScript) -->
        <div id="survey-step-1" class="survey-step active">
            <h3 class="survey-step-title">Крок 1: Для кого подарунок?</h3>
            <div class="survey-options survey-grid-3">
                @foreach($categories as $category)
                    <label class="survey-option-card">
                        <input type="radio" name="category_id" value="{{ $category->id }}" required>
                        <div class="survey-card-content">
                            <span>{{ $category->name }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
            <div class="survey-nav">
                <button type="button" class="btn-primary" onclick="nextStep(1, 2)">Далі</button>
            </div>
        </div>

        <!-- К. (JavaScript) -->
        <div id="survey-step-2" class="survey-step">
            <h3 class="survey-step-title">Крок 2: Який у вас бюджет?</h3>
            <div class="survey-options survey-grid-4">
                <label class="survey-option-card">
                    <input type="radio" name="price_range" value="0-500" required>
                    <div class="survey-card-content"><span>До 500 грн</span></div>
                </label>
                <label class="survey-option-card">
                    <input type="radio" name="price_range" value="500-1500">
                    <div class="survey-card-content"><span>500 - 1500 грн</span></div>
                </label>
                <label class="survey-option-card">
                    <input type="radio" name="price_range" value="1500-3000">
                    <div class="survey-card-content"><span>1500 - 3000 грн</span></div>
                </label>
                <label class="survey-option-card">
                    <input type="radio" name="price_range" value="3000-999999">
                    <div class="survey-card-content"><span>Від 3000 грн</span></div>
                </label>
                <label class="survey-option-card">
                    <input type="radio" name="price_range" value="0-999999">
                    <div class="survey-card-content"><span>Немає значення</span></div>
                </label>
            </div>
            <div class="survey-nav">
                <button type="button" class="btn-back" onclick="prevStep(2, 1)">Назад</button>
                <button type="button" class="btn-primary" onclick="nextStep(2, 3)">Далі</button>
            </div>
        </div>

        <!-- К. (JavaScript) -->
        <div id="survey-step-3" class="survey-step">
            <h3 class="survey-step-title">Крок 3: Чим захоплюється людина?</h3>
            <p style="text-align: center; margin-top: -1rem; margin-bottom: 1.5rem; color: var(--color-text-light);">Оберіть декілька варіантів (або пропустіть).</p>
            <!-- В (в. -->
            <div class="tag-checkbox-group" style="justify-content: center;">
                @forelse($tags as $tag)
                    <div class="tag-checkbox-item">
                        <input type="checkbox" name="tags[]" id="tag-{{ $tag->id }}" value="{{ $tag->id }}">
                        <label for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @empty
                    <p>Теги ще не створені в адмін-панелі.</p>
                @endforelse
            </div>
            <div class="survey-nav">
                <button type="button" class="btn-back" onclick="prevStep(3, 2)">Назад</button>
                <!-- Ц. -->
                <button type="submit" class="btn-submit" style="width: auto;">Знайти подарунки!</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function nextStep(current, next) {
        // M.
        let inputs = document.querySelectorAll(`#survey-step-${current} input[required]`);
        let valid = true;
        inputs.forEach(input => {
            if (input.type === 'radio' && !document.querySelector(`input[name="${input.name}"]:checked`)) {
                valid = false;
            }
        });

        if (valid) {
            document.getElementById(`survey-step-${current}`).classList.remove('active');
            document.getElementById(`survey-step-${next}`).classList.add('active');
        } else {
            // М.
        }
    }

    function prevStep(current, prev) {
        document.getElementById(`survey-step-${current}`).classList.remove('active');
        document.getElementById(`survey-step-${prev}`).classList.add('active');
    }
</script>
@endsection
