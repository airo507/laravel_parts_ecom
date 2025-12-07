@extends('layout')

@section('content')
    <div class="max-w-7xl mx-auto py-8 px-4">
        @if(!empty($q))
            <h1 class="text-2xl font-bold mb-4">
                Результаты по запросу: «{{ $q }}»
            </h1>
        @else
            <h1 class="text-2xl font-bold mb-4">
                Все запчасти
            </h1>
        @endif

        @if($spareParts->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($spareParts as $sparePart)
                    <article class="bg-white rounded-lg shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                        <a href="{{ route('catalog.card', $sparePart->id) }}">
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
                                <span class="text-indigo-700 font-bold text-lg">
                                    {{ $sparePart->price ? number_format($sparePart->price / 100, 2, ',', ' ') . ' ₽' : '—' }}
                                </span>
                                <button
                                    class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 transition add-to-cart"
                                    data-part-id="{{ $sparePart->id }}"
                                >
                                    В корзину
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $spareParts->links() }}
            </div>
        @else
            <div class="mt-6 text-gray-600">
                Товары по вашему запросу не найдены
            </div>
        @endif
    </div>
@endsection
