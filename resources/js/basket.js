const rubFormatter = new Intl.NumberFormat('ru-RU', {
    style: 'currency',
    currency: 'RUB',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    .getAttribute('content');

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const partId = this.getAttribute('data-part-id');
            console.log(document.querySelector('meta[name="csrf-token"]').content)
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({spare_part_id: partId, quantity: 1})
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Ответ сервера:', data);
                    alert(data.message);
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert('Ошибка: ' + error.message);
                });
        });
    });

    document.querySelectorAll('.buy-one-click').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const partId = this.getAttribute('data-part-id');

            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ spare_part_id: partId, quantity: 1 }),
            })
                .then(response => response.json().then(data => ({ ok: response.ok, data })))
                .then(({ ok, data }) => {
                    if (!ok || !data.success) {
                        throw new Error(data.message || 'Ошибка добавления в корзину');
                    }

                    // опционально можно обновить счётчик в шапке, как для обычной кнопки
                    const headerCountEl = document.getElementById('header-cart-count');
                    if (headerCountEl && typeof data.cart_items_count !== 'undefined') {
                        const count = data.cart_items_count;
                        if (count > 0) {
                            headerCountEl.textContent = count;
                            headerCountEl.classList.remove('hidden');
                        } else {
                            headerCountEl.textContent = '0';
                            headerCountEl.classList.add('hidden');
                        }
                    }

                    // сразу редиректим в корзину
                    window.location.href = '/basket';
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert('Ошибка: ' + error.message);
                });
        });
    });
});


document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', function() {
        updateQuantity(this.dataset.itemId, parseInt(this.value));
    });
});

document.querySelectorAll('.btn-increase').forEach(btn => {
    btn.addEventListener('click', function() {
        const itemId = this.dataset.itemId;
        const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
        const newQuantity = parseInt(input.value) + 1;
        if (newQuantity <= 10) {
            input.value = newQuantity;
            updateQuantity(itemId, newQuantity);
        }
    });
});

document.querySelectorAll('.btn-decrease').forEach(btn => {
    btn.addEventListener('click', function() {
        const itemId = this.dataset.itemId;
        const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
        const newQuantity = parseInt(input.value) - 1;
        if (newQuantity >= 1) {
        input.value = newQuantity;
            updateQuantity(itemId, newQuantity);
        }
    });
});

document.querySelectorAll('.btn-remove').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('Удалить товар из корзины?')) {
            removeItem(this.dataset.itemId);
        }
    });
});


function removeItem(itemId) {
    const item = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
    item.style.opacity = '0';
    item.style.transform = 'translateX(-20px)';
    item.style.transition = 'all 0.3s ease';

    setTimeout(() => {
        fetch(`/cart/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                item.remove();

                document.getElementById('cart-total').textContent = new Intl.NumberFormat('ru-RU').format(data.cart_total) + ' ₽';
                document.getElementById('cart-subtotal').textContent = new Intl.NumberFormat('ru-RU').format(data.cart_total) + ' ₽';
                document.getElementById('header-total').textContent = new Intl.NumberFormat('ru-RU').format(data.cart_total) + ' ₽';

                if (document.querySelectorAll('.cart-item').length === 0) {
                    location.reload();
                }
            }
        });
    }, 300);
}


document.addEventListener('DOMContentLoaded', () => {
    // Кнопка "-"
    document.querySelectorAll('.btn-decrease').forEach((btn) => {
        btn.addEventListener('click', () => {
            const itemId = btn.dataset.itemId;
            const row = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
            const input = row?.querySelector('.quantity-input');
            if (!input) return;

            let qty = parseInt(input.value, 10) || 1;
            if (qty <= 1) return;
            qty--;

            updateQuantity(itemId, qty);
        });
    });

    // Кнопка "+"
    document.querySelectorAll('.btn-increase').forEach((btn) => {
        btn.addEventListener('click', () => {
            const itemId = btn.dataset.itemId;
            const row = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
            const input = row?.querySelector('.quantity-input');
            if (!input) return;

            let qty = parseInt(input.value, 10) || 1;
            if (qty >= 10) return; // фронтенд-ограничение = max в твоей валидации
            qty++;

            updateQuantity(itemId, qty);
        });
    });

    // Ввод руками в инпут
    document.querySelectorAll('.quantity-input').forEach((input) => {
        input.addEventListener('change', () => {
            const itemId = input.dataset.itemId;
            let qty = parseInt(input.value, 10) || 1;

            // Держим в рамках 1–10, как в валидации
            if (qty < 1) qty = 1;
            if (qty > 10) qty = 10;
            input.value = qty;

            updateQuantity(itemId, qty);
        });
    });
});

function updateQuantity(cartItemId, quantity) {
    fetch(`/cart/update/${cartItemId}`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ quantity }),
    })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (!ok || !data.success) {
                const msg = data.message
                    || (data.errors ? Object.values(data.errors).flat().join('\n') : null)
                    || 'Ошибка при обновлении количества';
                throw new Error(msg);
            }

            const itemRow = document.querySelector(
                `.cart-item[data-item-id="${cartItemId}"]`
            );
            if (!itemRow) return;

            // обновляем инпут количества
            const qtyInput = itemRow.querySelector('.quantity-input');
            if (qtyInput) qtyInput.value = data.quantity;

            // строка "цена за штуку × количество"
            const priceRow = itemRow.querySelector('.item-price-row');
            if (priceRow) {
                // unit_price в копейках → делим на 100
                const unit = data.unit_price ?? data.item_total / data.quantity;
                priceRow.textContent =
                    `${rubFormatter.format(unit / 100)} × ${data.quantity}`;
            }

            // сумма по позиции
            const itemTotalEl = itemRow.querySelector('.item-total-price');
            if (itemTotalEl) {
                itemTotalEl.textContent = rubFormatter.format(data.item_total / 100);
            }

            // общая сумма
            const totalFormatted = rubFormatter.format(data.cart_total / 100);
            const cartTotalEl = document.getElementById('cart-total');
            const cartSubtotalEl = document.getElementById('cart-subtotal');
            const headerTotalEl = document.getElementById('header-total');

            if (cartTotalEl) cartTotalEl.textContent = totalFormatted;
            if (cartSubtotalEl) cartSubtotalEl.textContent = totalFormatted;
            if (headerTotalEl) headerTotalEl.textContent = totalFormatted;
        })
        .catch(err => alert(err.message || 'Ошибка при обновлении количества'));
}



