@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="text-3xl font-bold text-blue-900">Статистика системи</h1>
        <a href="{{ route('admin.items.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
            ← До керування об'єктами
        </a>
    </div>

    {{-- Інформаційні картки --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-600">
            <p class="text-sm text-gray-500 uppercase font-semibold">Усього об'єктів</p>
            <p class="text-3xl font-bold text-blue-900 mt-2">{{ $totalItems }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-600">
            <p class="text-sm text-gray-500 uppercase font-semibold">Опублікованих</p>
            <p class="text-3xl font-bold text-green-700 mt-2">{{ $publishedItems }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-600">
            <p class="text-sm text-gray-500 uppercase font-semibold">Користувачів</p>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUsers }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500 uppercase font-semibold">Активних заявок</p>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $activeApplications }}</p>
        </div>
    </div>

    {{-- Таблиця Топ-5 об'єктів --}}
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Топ-5 об'єктів за кількістю активних заявок</h2>

        @if($topItems->isEmpty())
            <p class="text-gray-500">Об'єктів поки немає.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-700 text-sm uppercase">
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Назва об'єкта</th>
                            <th class="py-3 px-4">Статус</th>
                            <th class="py-3 px-4">Активних заявок / Ліміт</th>
                            <th class="py-3 px-4 text-right">Заявки</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($topItems as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 text-gray-600">#{{ $item->id }}</td>
                                <td class="py-3 px-4 font-semibold text-blue-900">{{ $item->title }}</td>
                                <td class="py-3 px-4">
                                    @if($item->status === 'published')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Опубліковано</span>
                                    @elseif($item->status === 'draft')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-700">Чернетка</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Архівовано</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-medium">
                                    {{ $item->active_applications_count }} / {{ $item->capacity }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('admin.items.applications', $item) }}" class="text-blue-600 font-semibold hover:underline">
                                        Переглянути заявки →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection