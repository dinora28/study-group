@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-md p-8 border-l-4 border-blue-600">
        <div class="flex items-center gap-3 mb-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                {{ $item->category?->name ?? 'Без категорії' }}
            </span>
            <span class="text-sm text-gray-500">Автор: {{ $item->user?->name ?? 'Невідомий автор' }}</span>
        </div>

        <h1 class="text-3xl font-bold text-blue-900 mb-4">{{ $item->title }}</h1>
        <p class="text-lg text-gray-700 mb-6">{{ $item->description }}</p>

        @php
            $activeApplicationsCount = $item->applications()->where('status', 'active')->count();
            $freeSeats = max(0, $item->capacity - $activeApplicationsCount);
            $hasFreeSeats = $freeSeats > 0;
        @endphp

        <p class="text-sm font-semibold text-gray-700 mb-4">
            Вільних місць: <span class="text-blue-600">{{ $freeSeats }}</span> з {{ $item->capacity }}
        </p>

        <div class="mt-6 mb-6">
            {{-- Виведення повідомлень про успіх або помилку --}}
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

            {{-- Логіка кнопок --}}
            @auth
                @php
                    $hasActiveApplication = $item->applications()
                        ->where('user_id', auth()->id())
                        ->where('status', 'active')
                        ->exists();
                @endphp

                @if($hasActiveApplication)
                    <!-- Кнопка скасування (якщо вже подали заявку) -->
                    <form action="{{ route('applications.destroy', $item) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background-color: #dc2626; color: white;" class="px-6 py-2 font-semibold rounded transition">
                            Скасувати заявку
                        </button>
                    </form>
                @elseif($hasFreeSeats)
                    <!-- Кнопка подання (якщо є місця і заявка ще не подана) -->
                    <form action="{{ route('applications.store', $item) }}" method="POST">
                        @csrf
                        <button type="submit" style="background-color: #16a34a; color: white;" class="px-6 py-2 font-semibold rounded transition">
                            Подати заявку
                        </button>
                    </form>
                @else
                    <!-- Якщо ліміт досягнуто -->
                    <p class="text-red-600 font-bold text-lg">На жаль, усі місця вже зайняті.</p>
                @endif
            @else
                <!-- Якщо користувач не увійшов -->
                <p class="text-gray-600">
                    Щоб подати заявку, будь ласка, 
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline">увійдіть</a> або 
                    <a href="{{ route('register') }}" class="text-blue-600 hover:underline">зареєструйтесь</a>.
                </p>
            @endauth
        </div>
        
        <a href="/items" class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">← Назад до каталогу</a>
    </div>
</div>
@endsection