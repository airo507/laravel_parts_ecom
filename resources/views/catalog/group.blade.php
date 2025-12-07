@extends('layout')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Товары группы: {{ $group->name }}</h1>

                @if($spareParts->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach($spareParts as $sparePart)
                                <article class="bg-white rounded-lg shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                                    <a href="{{ route('catalog.card', $sparePart->id) }}">

                                    {{-- Картинка товара --}}
                                    @if($sparePart->image)
                                        <img src="{{ asset('storage/' . $sparePart->image) }}"
                                             alt="{{ $sparePart->name }}"
                                             class="w-full h-48 object-cover"/>
                                    @else
                                        <img src="https://via.placeholder.com/300x200?text=Нет+фото"
                                             alt="{{ $sparePart->name }}"
                                             class="w-full h-48 object-cover"/>
                                    @endif
                                    </a>

                                    <div class="p-4 flex flex-col flex-grow">
                                        <h3 class="text-lg font-semibold mb-1 truncate">{{ $sparePart->name }}</h3>
                                        <p class="text-sm text-gray-600 mb-2">Артикул: {{ $sparePart->part_number }}</p>
                                        <div class="flex items-center justify-between mt-auto">
                                            {{-- Цена, если есть --}}
                                            <span class="text-indigo-700 font-bold text-lg">
                                                {{ number_format($sparePart->price ?? 0, 0, ',', ' ') }} ₽
                                            </span>
                                            {{-- Кнопка добавить в корзину --}}
                                            <button
                                                class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded transition shadow-sm add-to-cart"
                                                data-part-id="{{ $sparePart->id }}"
                                            >
                                                В корзину
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        В данной группе товары отсутствуют
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
