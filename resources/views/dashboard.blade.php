@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="bg-white rounded-xl shadow-md p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-blue-900">Особистий кабінет</h1>
            <p class="text-gray-600 mt-1">Вітаємо, {{ $user->name }} ({{ $user->email }})</p>
        </div>

        {{-- Повідомлення про успіх або помилку --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        <h2 class="text-xl font-semibold text-gray-800 mb-4">Мої заявки</h2>

        @if($applications->isEmpty())
            <div class="p-6 bg-gray-50 rounded-lg text-center text-gray-600">
                <p class="mb-3">Ви ще не подали жодної заявки.</p>
                <a href="/items" class="text-blue-600 font-semibold hover:underline">
                    Перейти до каталогу →
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-700 text-sm uppercase">
                            <th class="py-3 px-4">Об'єкт</th>
                            <th class="py-3 px-4">Дата подання</th>
                            <th class="py-3 px-4">Статус</th>
                            <th class="py-3 px-4 text-right">Дія</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($applications as $application)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium">
                                    @if($application->item)
                                        <a href="{{ url('/items/' . $application->item->id) }}" class="text-blue-600 hover:underline">
                                            {{ $application->item->title }}
                                        </a>
                                    @else
                                        <span class="text-gray-400">Об'єкт видалено</span>
                                    @endif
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
                                <td class="py-3 px-4 text-right">
                                    @if($application->status === 'active' && $application->item)
                                        <form action="{{ route('applications.destroy', $application->item) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background-color: #dc2626; color: white;" class="px-3 py-1 text-sm font-semibold rounded transition">
                                                Скасувати
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-sm">—</span>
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