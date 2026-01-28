document.addEventListener('DOMContentLoaded', function() {
    // Слушаем клики на всем теле страницы
    document.body.addEventListener('click', function(e) {
        // Ищем, был ли клик по кнопке с классом .add-to-cart
        const button = e.target.closest('.add-to-cart');

        // Если клик мимо кнопки или кнопки нет — выходим
        if (!button) return;

        e.preventDefault(); // Отменяем стандартное действие

        const partId = button.dataset.partId;
        const url = button.dataset.action; // Вспоминаем data-action из шаблона

        if (!partId || !url) return;

        // Настройка
        const originalText = button.innerText;
        button.disabled = true;
        button.innerText = '...';

        // Получаем CSRF токен (обязательно для POST запросов в Laravel)
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Отправка запроса
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                spare_part_id: partId,
                quantity: 1
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Если всё ок
                    button.innerText = 'Добавлено';

                    // Обновляем счетчик, если есть
                    const counter = document.getElementById('cart-count');
                    if (counter) counter.innerText = data.quantity; // Или общее кол-во, если вернул сервер

                    // Возвращаем кнопку обратно через 2 секунды
                    setTimeout(() => {
                        button.innerText = originalText;
                        button.disabled = false;
                    }, 2000);
                } else {
                    alert('Ошибка: ' + data.message);
                    button.innerText = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                button.innerText = originalText;
                button.disabled = false;
                alert('Произошла ошибка соединения');
            });
    });
});
