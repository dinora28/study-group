@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <h1 class="text-3xl font-bold text-blue-900">Керування об'єктами (Адмін-панель)</h1>
        <a href="{{ route('admin.items.create') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">
            + Створити об'єкт
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-amber-100 border-l-4 border-amber-500 text-amber-900 p-4 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-800 text-white text-sm uppercase">
                <tr>
                    <th class="py-3.5 px-4">ID</th>
                    <th class="py-3.5 px-4">Назва</th>
                    <th class="py-3.5 px-4">Категорія</th>
                    <th class="py-3.5 px-4">Місць / Активних заявок</th>
                    <th class="py-3.5 px-4">Статус</th>
                    <th class="py-3.5 px-4 text-right">Дії (CRUD)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm">
                @foreach($items as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3.5 px-4 font-bold text-gray-600">#{{ $item->id }}</td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                @if($item->image_path)
                                    <img src="{{ asset('storage/' . $item->image_path) }}" alt=""
                                         class="h-10 w-14 shrink-0 rounded object-cover border border-gray-200">
                                @else
                                    <span class="h-10 w-14 shrink-0 rounded bg-blue-50 flex items-center justify-center text-xs text-blue-300">—</span>
                                @endif
                                <span class="font-semibold text-gray-900">{{ $item->title }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-gray-600">{{ $item->category->name ?? 'Немає' }}</td>
                        <td class="py-3.5 px-4 text-gray-600">{{ $item->capacity }} / {{ $item->applications_count }}</td>
                        <td class="py-3.5 px-4">
                            @if($item->status === 'published')
                                <span class="bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">Опубліковано</span>
                            @elseif($item->status === 'draft')
                                <span class="bg-gray-200 text-gray-700 px-2.5 py-1 rounded-full text-xs font-semibold">Чернетка</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold">Архівовано</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.items.applications', $item) }}" class="text-indigo-600 hover:underline font-medium">Заявки</a>
                            <a href="{{ route('admin.items.show', $item) }}" class="text-blue-600 hover:underline font-medium">Перегляд</a>
                            <a href="{{ route('admin.items.edit', $item) }}" class="text-amber-600 hover:underline font-medium">Редагувати</a>
                            
                            <form action="{{ route('admin.items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Ви дійсно хочете видалити цей об\'єкт?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Видалити</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection