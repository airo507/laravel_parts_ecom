@props(['sparePart'])

<article class="bg-white rounded-lg shadow hover:shadow-lg transition flex flex-col overflow-hidden">
    <a href="{{ route('catalog.card', $sparePart->id) }}">
        <img src="{{ $sparePart->image_url }}" alt="{{ $sparePart->name }}" class="w-full h-48 object-contain" loading="lazy"/>
    </a>

    <div class="p-4 flex flex-col flex-grow">
        <h3 class="text-lg font-semibold mb-1 truncate">{{ $sparePart->name }}</h3>
        <p class="text-sm text-gray-600 mb-2">Артикул: {{ $sparePart->part_number }}</p>

        <div class="flex items-center justify-between mt-auto">
            <span class="text-indigo-700 font-bold text-lg">{{ $sparePart->formatted_price }}</span>
            <button class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 transition add-to-cart" data-part-id="{{ $sparePart->id }}">
                В корзину
            </button>
        </div>
    </div>
</article>
<script>

</script>
