@if($spareParts->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($spareParts as $sparePart)
            <x-spare-card :spare-part="$sparePart" />
        @endforeach
    </div>
@else
    <div class="alert alert-info">
        Товары пока отсутствуют
    </div>
@endif
