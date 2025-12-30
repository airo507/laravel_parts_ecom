@if($spareParts->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($spareParts as $sparePart)
            <article class="bg-white rounded-lg shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                <a href="{{ route('catalog.card', $sparePart->id) }}">

                    {{-- Картинка товара --}}
                    @php
                        $firstImage = $sparePart->images->whereNotNull('file_path')->first();
                    @endphp

                    @if($firstImage)
                        <img src="{{ Storage::url($firstImage->file_path) }}"
                             alt="{{ $firstImage->alt ?? $sparePart->name }}"
                             class="w-full h-48 object-cover"/>
                    @else
                        <img src="{{ asset('images/no-photos.png') }}"
                             alt="{{ $sparePart->name }}"
                             class="w-full h-48 object-contain"/>
                    @endif
                </a>

                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="text-lg font-semibold mb-1 truncate">{{ $sparePart->name }}</h3>
                    <p class="text-sm text-gray-600 mb-2">Артикул: {{ $sparePart->part_number }}</p>
                    <div class="flex items-center justify-between mt-auto">
                        {{-- Цена, если есть --}}
                        <span class="text-indigo-700 font-bold text-lg">
                            {{ $sparePart->price ? number_format($sparePart->price / 100, 2, ',', ' ') . ' ₽' : '—' }}
                        </span>
                        {{-- Кнопка добавить в корзину --}}
                        <button class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 transition add-to-cart" data-part-id="{{ $sparePart->id }}">
                            В корзину
                        </button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="alert alert-info">
        Товары пока отсутствуют
    </div>
@endif
