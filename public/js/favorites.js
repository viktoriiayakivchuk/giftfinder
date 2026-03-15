document.addEventListener('DOMContentLoaded', function() {
    const favoriteButtons = document.querySelectorAll('.favorite-btn');

    favoriteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            
            fetch(`/favorite/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Зміна стану серця
                    if (data.favorited) {
                        // Товар вподобаний - червоне серце
                        this.innerHTML = '❤️';
                        this.classList.add('text-danger');
                    } else {
                        // Товар не вподобаний - біле серце
                        this.innerHTML = '🤍';
                        this.classList.remove('text-danger');
                    }
                }
            })
            .catch(error => {
                console.error('Помилка:', error);
                alert('Не вдалося оновити статус');
            });
        });
    });
});