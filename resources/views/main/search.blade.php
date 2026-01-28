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
                    <x-spare-card :spare-part="$sparePart" />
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
