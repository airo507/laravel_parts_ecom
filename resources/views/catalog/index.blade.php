@extends('layout')

@section('content')
    <main class="container w-full px-0 py-8">
        <section class="mb-12">
            <h1 class="text-3xl md:text-4xl font-extrabold text-indigo-800 mb-8 text-center">
                Каталог запчастей по разделам
            </h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($productGroups as $group)
                    <a href="{{ route('catalog.group', $group) }}"
                       class="flex items-center bg-white rounded-xl shadow hover:shadow-lg transition group p-5 gap-5 hover:bg-indigo-50">
                        {{-- Иконка или миниатюра группы, если есть --}}
                        @if($group->image)
                            <img src="{{ asset('storage/'.$group->image) }}" alt="{{ $group->name }}"
                                 class="w-16 h-16 object-contain rounded-lg bg-gray-100 border" />
                        @else
                            <div class="w-16 h-16 flex items-center justify-center rounded-lg bg-indigo-100 text-indigo-400 text-3xl font-bold select-none">
                                {{ mb_substr($group->name, 0, 1) }}
                            </div>
                        @endif

                        <div class="flex flex-col flex-1">
                            <span class="text-lg md:text-xl font-semibold text-indigo-700 group-hover:underline">{{ $group->name }}</span>
                            @if($group->description)
                                <span class="text-gray-500 text-sm mt-1">{{ $group->description }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

@endsection
