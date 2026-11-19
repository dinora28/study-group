@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-blue-900 mb-6">Каталог заходів та дисциплін</h1>

    {{-- Форма пошуку та фільтрації --}}
    <form method="GET" action="{{ url('/items') }}" class="bg-white p-6 rounded-xl shadow-sm mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- Текстовий пошук --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Пошук за назвою</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Введіть назву..."
                       class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>

            {{-- Список категорій --}}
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

            {{-- Дата початку: від --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Початок від</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>

            {{-- Дата початку: до --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Початок до</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>
        </div>

        {{-- Кнопки пошуку та скидання --}}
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

    {{-- Список об'єктів або повідомлення, якщо нічого не знайдено --}}
    @if($items->isEmpty())
        <div class="bg-white p-10 rounded-xl shadow-sm text-center text-gray-600">
            <p class="text-lg font-medium mb-2">За вашим запитом нічого не знайдено.</p>
            <a href="{{ url('/items') }}" class="text-blue-600 hover:underline">Показати всі об'єкти</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($items as $item)
                <div class="bg-white rounded-xl shadow-md p-6 flex flex-col justify-between border-t-4 border-blue-600">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                            {{ $item->category->name ?? 'Без категорії' }}
                        </span>
                        <h2 class="text-xl font-bold text-blue-900 mt-3 mb-2">{{ $item->title }}</h2>
                        <p class="text-gray-600 text-sm mb-4">
                            {{ \Illuminate\Support\Str::limit($item->description, 100) }}
                        </p>
                    </div>
                    <div class="pt-4 border-t flex items-center justify-between">
                        <span class="text-xs text-gray-500">
                            Місць: {{ $item->capacity }}
                        </span>
                        <a href="{{ url('/items/' . $item->id) }}" class="text-blue-600 font-semibold text-sm hover:underline">
                            Детальніше →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Пагінація --}}
        <div class="mt-8">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection