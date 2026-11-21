@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md p-8 border-l-4 border-blue-600">
        <div class="flex justify-between items-start mb-4">
            <div>
                <span class="text-xs font-bold uppercase text-blue-600 bg-blue-50 px-3 py-1 rounded-full">{{ $item->category?->name ?? 'Немає' }}</span>
                <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $item->title }}</h1>
            </div>
            <span class="text-sm font-semibold px-3 py-1 rounded bg-gray-100 text-gray-700">Статус: {{ $item->status }}</span>
        </div>

        <p class="text-gray-700 text-lg mb-6">{{ $item->description }}</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-lg text-sm mb-6">
            <div><strong>Початок:</strong> {{ $item->starts_at ? $item->starts_at->format('d.m.Y H:i') : 'Не вказано' }}</div>
            <div><strong>Завершення:</strong> {{ $item->ends_at ? $item->ends_at->format('d.m.Y H:i') : 'Не вказано' }}</div>
            <div><strong>Ліміт місць:</strong> {{ $item->capacity }} (Подано заявок: {{ $item->applications?->count() ?? 0 }})</div>
        </div>

        <div class="flex space-x-3">
            <a href="{{ route('admin.items.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">← До списку</a>
            <a href="{{ route('admin.items.edit', $item) }}" class="bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition">Редагувати</a>
        </div>
    </div>
</div>
@endsection