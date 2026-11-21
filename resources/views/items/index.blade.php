@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-blue-900 mb-6">Каталог заходів та дисциплін</h1>

    {{-- Форма пошуку та фільтрації --}}
    <form method="GET" action="{{ url('/items') }}" class="bg-white p-6 rounded-xl shadow-sm mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Пошук за назвою</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Введіть назву..."
                       class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Категорія</label>
                <select name="category_id" class="w-full border-gray-300 rounded-lg shadow-sm">
                    <option value="">Усі категорії</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Початок від</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Початок до</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>
        </div>

        <div class="mt-4 flex items-center gap-3">
            <button type="submit" style="background-color: #2563eb; color: white;"
                    class="px-5 py-2 rounded-lg font-semibold transition">
                Застосувати
            </button>
            <a href="{{ url('/items') }}"
               class="px-5 py-2 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition">
                Скинути фільтри
            </a>
        </div>
    </form>

    @if($items->isEmpty())
        <div class="bg-white p-10 rounded-xl shadow-sm text-center text-gray-600">
            <p class="text-lg font-medium mb-2">За вашим запитом нічого не знайдено.</p>
            <a href="{{ url('/items') }}" class="text-blue-600 hover:underline">Показати всі об'єкти</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($items as $item)
                @php
                    $freeSeats = max(0, $item->capacity - ($item->active_applications_count ?? 0));
                @endphp
                <div class="bg-white rounded-xl shadow-md overflow-hidden flex flex-col justify-between border-t-4 border-blue-600">
                    <div>
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}"
                                 class="w-full h-44 object-cover">
                        @else
                            <div class="w-full h-44 bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center text-blue-700 font-semibold text-sm px-4 text-center">
                                {{ $item->category?->name ?? 'Група С-55' }}
                            </div>
                        @endif

                        <div class="p-6 pb-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                                {{ $item->category?->name ?? 'Без категорії' }}
                            </span>
                            <h2 class="text-xl font-bold text-blue-900 mt-3 mb-2">{{ $item->title }}</h2>
                            <p class="text-gray-600 text-sm mb-3">
                                {{ \Illuminate\Support\Str::limit($item->description, 100) }}
                            </p>
                            <p class="text-xs text-gray-500">
                                <strong>Початок:</strong> {{ $item->starts_at ? $item->starts_at->format('d.m.Y H:i') : 'Не вказано' }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t flex items-center justify-between bg-gray-50">
                        <span class="text-xs font-semibold {{ $freeSeats > 0 ? 'text-gray-700' : 'text-red-600' }}">
                            Вільних місць: {{ $freeSeats }} з {{ $item->capacity }}
                        </span>
                        <a href="{{ url('/items/' . $item->id) }}" class="text-blue-600 font-semibold text-sm hover:underline">
                            Детальніше →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection