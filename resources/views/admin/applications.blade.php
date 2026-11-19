@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="bg-white rounded-xl shadow-md p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-blue-900">Заявки на об'єкт: {{ $item->title }}</h1>
                <p class="text-sm text-gray-500 mt-1">Усього записів: {{ $applications->count() }}</p>
            </div>
            <a href="{{ route('admin.statistics') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                ← До статистики
            </a>
        </div>

        @if($applications->isEmpty())
            <div class="p-6 bg-gray-50 rounded-lg text-center text-gray-600">
                На цей об'єкт ще не подано жодної заявки.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-700 text-sm uppercase">
                            <th class="py-3 px-4">Користувач</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Дата подання</th>
                            <th class="py-3 px-4">Статус</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($applications as $application)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium text-gray-900">
                                    {{ $application->user->name ?? 'Невідомий' }}
                                </td>
                                <td class="py-3 px-4 text-gray-600 text-sm">
                                    {{ $application->user->email ?? '—' }}
                                </td>
                                <td class="py-3 px-4 text-gray-600 text-sm">
                                    {{ $application->created_at->format('d.m.Y H:i') }}
                                </td>
                                <td class="py-3 px-4">
                                    @if($application->status === 'active')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Активна
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-700">
                                            Скасована
                                        </span>
                                    @endif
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