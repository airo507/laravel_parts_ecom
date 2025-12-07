@extends('layout')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Хлебные крошки -->
{{--            <nav class="flex mb-8" aria-label="Breadcrumb">--}}
{{--                <ol class="inline-flex items-center space-x-1 md:space-x-3">--}}
{{--                    <li class="inline-flex items-center">--}}
{{--                        <a href="/" class="text-gray-600 hover:text-blue-600 inline-flex items-center">--}}
{{--                            <svg class="w-5 h-5 mr-2.5" fill="currentColor" viewBox="0 0 20 20">--}}
{{--                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>--}}
{{--                            </svg>--}}
{{--                            Главная--}}
{{--                        </a>--}}
{{--                    </li>--}}
{{--                    <li>--}}
{{--                        <div class="flex items-center">--}}
{{--                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">--}}
{{--                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>--}}
{{--                            </svg>--}}
{{--                            <span class="ml-1 text-gray-500 md:ml-2">Корзина</span>--}}
{{--                        </div>--}}
{{--                    </li>--}}
{{--                </ol>--}}
{{--            </nav>--}}

            <!-- Заголовок -->
{{--            <div class="flex items-center justify-between mb-8">--}}
{{--                <div>--}}
{{--                    <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">--}}
{{--                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>--}}
{{--                        </svg>--}}
{{--                        Корзина--}}
{{--                    </h1>--}}
{{--                    @if($cartItems->count() > 0)--}}
{{--                        <p class="text-gray-600 mt-2">{{ $cartItems->count() }} {{ $cartItems->count() === 1 ? 'товар' : ($cartItems->count() < 5 ? 'товара' : 'товаров') }}</p>--}}
{{--                    @endif--}}
{{--                </div>--}}

{{--                @if($cartItems->count() > 0)--}}
{{--                    <div class="bg-white rounded-full px-6 py-2 shadow-md">--}}
{{--                        <span class="text-sm text-gray-500">Общая сумма:</span>--}}
{{--                        <span class="text-2xl font-bold text-blue-600 ml-2" id="header-total">{{ number_format($total, 0, ',', ' ') }} ₽</span>--}}
{{--                    </div>--}}
{{--                @endif--}}
{{--            </div>--}}

            @if($cartItems->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Список товаров -->
                    <div class="lg:col-span-2 space-y-4">
                        @foreach($cartItems as $item)
                            <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 p-6 cart-item" data-item-id="{{ $item->id }}">
                                <div class="flex flex-col sm:flex-row gap-6">
                                    <!-- Изображение -->
                                    <div class="flex-shrink-0">
                                        <img src="{{ $item->sparePart->image ?? 'https://via.placeholder.com/120' }}"
                                             alt="{{ $item->sparePart->name }}"
                                             class="w-32 h-32 object-cover rounded-xl bg-gray-100">
                                    </div>

                                    <!-- Информация о товаре -->
                                    <div class="flex-grow">
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $item->sparePart->name }}</h3>
                                                <div class="flex flex-wrap gap-2 mb-2">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $item->sparePart->part_number }}
                                                </span>
                                                    @if($item->sparePart->manufacturer)
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        {{ $item->sparePart->manufacturer->name }}
                                                    </span>
                                                    @endif
                                                </div>

                                                <!-- Наличие -->
                                                @if($item->sparePart->quantity > 10)
                                                    <div class="flex items-center text-sm text-green-600">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        В наличии
                                                    </div>
                                                @elseif($item->sparePart->quantity > 0)
                                                    <div class="flex items-center text-sm text-yellow-600">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Осталось мало
                                                    </div>
                                                @else
                                                    <div class="flex items-center text-sm text-red-600">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Нет в наличии
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Кнопка удаления -->
                                            <button class="btn-remove text-gray-400 hover:text-red-600 transition-colors p-2 hover:bg-red-50 rounded-lg"
                                                    data-item-id="{{ $item->id }}"
                                                    title="Удалить">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Цена и количество -->
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-4">
                                            <!-- Управление количеством -->
                                            <div class="flex items-center gap-3">
                                                <span class="text-sm text-gray-500">Количество:</span>
                                                <div class="flex items-center border border-gray-300 rounded-lg">
                                                    <button class="btn-decrease px-3 py-2 text-gray-600 hover:bg-gray-100 hover:text-blue-600 transition-colors rounded-l-lg"
                                                            data-item-id="{{ $item->id }}">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                        </svg>
                                                    </button>
                                                    <input type="number"
                                                           class="quantity-input w-16 text-center border-x border-gray-300 py-2 font-semibold text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                           value="{{ $item->quantity }}"
                                                           min="1"
                                                           max="10"
                                                           data-item-id="{{ $item->id }}">
                                                    <button class="btn-increase px-3 py-2 text-gray-600 hover:bg-gray-100 hover:text-blue-600 transition-colors rounded-r-lg"
                                                            data-item-id="{{ $item->id }}">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Цены -->
                                            <div class="text-right">
                                                <div class="text-sm text-gray-500 mb-1 item-price-row">{{ number_format($item->sparePart->price / 100, 2, ',', ' ') }} ₽ × {{ $item->quantity }}</div>
                                                <div class="text-2xl font-bold text-gray-900 item-total-price">
                                                    {{ number_format($item->quantity * $item->sparePart->price / 100, 2, ',', ' ') }} ₽
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Итоговая сумма -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Итого</h3>

                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between text-gray-600">
                                    <span>Товары ({{ $cartItems->sum('quantity') }} шт.)</span>
                                    <span class="font-semibold" id="cart-subtotal">{{ number_format($total / 100, 2, ',', ' ') }} ₽</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Доставка</span>
                                    <span class="text-sm text-gray-400">при оформлении</span>
                                </div>
                                <div class="border-t border-gray-200 pt-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-lg font-semibold text-gray-900">Итого:</span>
                                        <span class="text-3xl font-bold text-blue-600" id="cart-total">{{ number_format($total / 100, 2, ',', ' ') }} ₽</span>
                                    </div>
                                </div>
                            </div>

                            <a href="/checkout"
                               class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors duration-200 flex items-center justify-center gap-2 mb-3">
                                Оформить заказ
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>

                            <a href="/"
                               class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition-colors duration-200 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Продолжить покупки
                            </a>

                            <!-- Преимущества -->
                            <div class="mt-6 pt-6 border-t border-gray-200 space-y-3">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-green-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div class="text-sm text-gray-600">
                                        <div class="font-semibold">Гарантия качества</div>
                                        <div class="text-gray-500">Только оригинальные запчасти</div>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"></path>
                                    </svg>
                                    <div class="text-sm text-gray-600">
                                        <div class="font-semibold">Быстрая доставка</div>
                                        <div class="text-gray-500">По всей России</div>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-purple-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div class="text-sm text-gray-600">
                                        <div class="font-semibold">Удобная оплата</div>
                                        <div class="text-gray-500">Наличные или картой</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Пустая корзина -->
                <div class="bg-white rounded-3xl shadow-lg p-12 text-center max-w-2xl mx-auto">
                    <div class="mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Корзина пуста</h2>
                    <p class="text-gray-600 mb-8">Добавьте товары из каталога, чтобы оформить заказ</p>
                    <a href="/"
                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-xl transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Перейти в каталог
                    </a>
                </div>
            @endif
        </div>
    </div>


@endsection
