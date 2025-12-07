@extends('layout')

@section('content')
        <section class="relative bg-indigo-600 text-white rounded-lg p-12 mb-12 flex items-center justify-center shadow-lg">
            <h1 class="text-5xl font-extrabold max-w-4xl text-center leading-tight drop-shadow-lg">
                Добро пожаловать в интернет-магазин AutoParts
            </h1>
            <!-- Можно добавить фоновые элементы, например, абстрактные фигуры, через ::before или SVG -->
        </section>

        <section>
            <h2 class="text-xl font-semibold mb-4">Популярные категории</h2>
            @include('main.group', ['groups' => $productGroups])
        </section>

        <section class="mt-12">
            <h2 class="text-xl font-semibold mb-4">Популярные товары</h2>
            @include('main.popular_items', ['spareParts' => $spareParts])
        </section>

        <section class="mt-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- Преимущество 1 -->
                <div class="bg-blue-50 rounded-xl shadow p-6 flex flex-col items-start gap-4">
                    <span class="text-3xl">🚚</span>
                    <h3 class="text-lg font-bold text-gray-900">Быстрая доставка</h3>
                    <p class="text-gray-600">Курьеры по городу и транспортные компании по России.</p>
                </div>
                <!-- Преимущество 2 -->
                <div class="bg-blue-50 rounded-xl shadow p-6 flex flex-col items-start gap-4">
                    <span class="text-3xl">🔧</span>
                    <h3 class="text-lg font-bold text-gray-900">Подбор по VIN</h3>
                    <p class="text-gray-600">Минимум ошибок при выборе совместимых деталей.</p>
                </div>
                <!-- Преимущество 3 -->
                <div class="bg-blue-50 rounded-xl shadow p-6 flex flex-col items-start gap-4">
                    <span class="text-3xl">💳</span>
                    <h3 class="text-lg font-bold text-gray-900">Оплата как удобно</h3>
                    <p class="text-gray-600">Карты, СБП, рассрочка.</p>
                </div>
                <!-- Преимущество 4 -->
                <div class="bg-blue-50 rounded-xl shadow p-6 flex flex-col items-start gap-4">
                    <span class="text-3xl">🛡️</span>
                    <h3 class="text-lg font-bold text-gray-900">Гарантия возврата</h3>
                    <p class="text-gray-600">14 дней на обмен или возврат.</p>
                </div>
            </div>
        </section>

        <section class="mt-12">
            <div class="bg-blue-100 rounded-xl shadow p-6 flex flex-col items-start gap-4">
        <span class="text-xl font-bold text-gray-900 block mb-4">
            Скидки и подборки каждую неделю
          </span>
                <form class="flex flex-col sm:flex-row gap-4 sm:items-center">
                    <input type="email" placeholder="Введите e-mail"
                           class="rounded-lg bg-white border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-green-400 w-full max-w-xs" />
                    <button type="submit"
                            class="bg-green-500 text-white font-semibold rounded-lg px-6 py-2 hover:bg-green-600 transition">
                        Подписаться
                    </button>
                </form>
            </div>
        </section>

@endsection


