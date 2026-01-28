@extends('layout')

@section('content')

    {{-- Верхний блок с фото и названием --}}
    <section class="flex flex-col md:flex-row gap-8 bg-white rounded-xl shadow-lg p-6 mb-8">
        {{-- Картинки (можно добавить карусель или превью) --}}
        <div class="flex-1 flex flex-col items-center gap-4">
            @foreach($sparePart->images->whereNotNull('file_path') as $image)
                <img src="{{ Storage::url($image->file_path) }}"
                     alt="{{ $image->alt ?? 'Фото ' . $sparePart->name }}"
                     class="w-full max-w-xs rounded-lg object-contain border shadow"/>
                @break
            @endforeach

            {{-- Если нет изображений с file_path --}}
            @if($sparePart->images->whereNotNull('file_path')->isEmpty())
                <img src="{{ asset('images/no-photos.png') }}"
                     alt="{{ $sparePart->name }}"
                     class="w-full max-w-xs rounded-lg object-contain border shadow"/>
            @endif

            {{-- Галерею других фото можно реализовать ниже --}}
        </div>

        {{-- Описание, цена, характеристики --}}
        <div class="flex-1 flex flex-col gap-6 justify-center">
            <h1 class="text-3xl font-extrabold text-indigo-800 mb-2">
                {{ $sparePart->name }}
            </h1>

            <p class="text-gray-500 mb-2">
                <span class="font-semibold">Артикул:</span>
                {{ $sparePart->part_number ?? 'Нет данных' }}
            </p>

            <div class="flex items-center gap-4 mb-2">
                @if($sparePart->old_price)
                    <span class="text-lg text-gray-400 line-through">{{ number_format($sparePart->old_price, 0, ',', ' ') }} ₽</span>
                @endif
                <span class="text-2xl font-bold text-green-600">{{ $sparePart->formatted_price }} ₽</span>
                <span class="ml-2 px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full">
                    В наличии
                </span>
            </div>

            <div class="flex flex-wrap gap-3 my-4">
                <button
                    class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded transition shadow-sm add-to-cart"
                    data-part-id="{{ $sparePart->id }}"
                >
                    В корзину
                </button>
                <button
                    class="px-6 py-2 border border-indigo-600 text-indigo-700 rounded hover:bg-indigo-50 font-semibold transition buy-one-click"
                    data-part-id="{{ $sparePart->id }}"
                >
                    Купить в 1 клик
                </button>
            </div>

            {{-- Характеристики --}}
            <table class="text-sm bg-gray-50 rounded-md shadow p-2">
                <tbody>
                <tr>
                    <td class="py-1 pr-4 text-gray-500">Гарантия:</td>
                    <td class="py-1 text-gray-900 font-medium">180 дней</td>
                </tr>
                <tr>
                    <td class="py-1 pr-4 text-gray-500">Вес:</td>
                    <td class="py-1 text-gray-900">{{ $sparePart->weight ?? '' }}</td>
                </tr>
                <tr>
                    <td class="py-1 pr-4 text-gray-500">Размер:</td>
                    <td class="py-1 text-gray-900">{{ $sparePart?->size ?? '' }}</td>
                </tr>
                <tr>
                    <td class="py-1 pr-4 text-gray-500">Состояние:</td>
                    <td class="py-1 text-gray-900 font-medium">{{ $sparePart?->condition === 'new' ? 'Новый' : 'Б/У'  }}</td>
                </tr>
                <tr>
                    <td class="py-1 pr-4 text-gray-500">Производитель:</td>
                    <td class="py-1 text-gray-900">{{ $sparePart?->manufacturer?->name ?? '' }}</td>
                </tr>
                <tr>
                    <td class="py-1 pr-4 text-gray-500">Страна производитель:</td>
                    <td class="py-1 text-gray-900">{{ $sparePart?->manufacturer?->country ?? '' }}</td>
                </tr>
                <tr>
                    <td class="py-1 pr-4 text-gray-500">Модель техники:</td>
                    <td class="py-1 text-gray-900">{{ $sparePart?->equipmentModels->pluck('name')->join(', ') }}</td>
                </tr>
                <tr>
                    <td class="py-1 pr-4 text-gray-500">Каталожная группа:</td>
                    <td class="py-1 text-gray-900">{{ $sparePart->product_group?->name ?? '' }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Описание (при наличии) --}}
    @if(!empty($sparePart->description))
        <section class="mb-8">
            <h2 class="text-xl font-semibold text-indigo-700 mb-2">Описание</h2>
            <div class="bg-white border rounded-lg p-5 text-gray-800">
                {{ $sparePart->description }}
            </div>
        </section>
    @endif

    {{-- Применение (если есть данные) --}}
    @if(!empty($sparePart->equipmentModels))
        <section class="mb-8">
            <h2 class="text-xl font-semibold text-indigo-700 mb-3">Применение</h2>
            <ul class="list-disc list-inside text-gray-700">
                @foreach($sparePart->equipmentModels as $model)
                    <li>
                        {{ $model->name }}
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

@endsection

