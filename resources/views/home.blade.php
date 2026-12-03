@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Привітання та призначення системи -->
    <section class="relative mb-12 rounded-2xl shadow-lg overflow-hidden border border-white/70">
        <img src="{{ asset('images/hero-group.jpg') }}"
             srcset="{{ asset('images/hero-group-sm.jpg') }} 960w, {{ asset('images/hero-group.jpg') }} 1920w"
             sizes="(min-width: 1280px) 1280px, 100vw"
             alt="Навчальна група С-55"
             class="absolute inset-0 w-full h-full object-cover">

        <!-- Легка біла вуаль: фото трохи просвічує, а текст добре читається -->
        <div class="absolute inset-0 bg-gradient-to-b from-white/45 via-white/65 to-white/80"></div>

        <div class="relative px-6 py-16 md:py-24 text-center">
            <span class="inline-block mb-4 px-4 py-1.5 rounded-full bg-white/80 backdrop-blur-sm text-xs font-bold uppercase tracking-widest text-blue-700 shadow-sm">
                Навчальна група С-55
            </span>
            <h1 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4 drop-shadow-sm">Портал навчальної групи С-55</h1>
            <p class="text-lg text-gray-800 max-w-3xl mx-auto mb-8">
                Офіційний вебпортал групи С-55 для організації навчальних консультацій, спільних заходів, організаційних зборів та онлайн-реєстрації курсантів.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('items.index') }}"
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:bg-blue-700 transition">
                    Перейти до каталогу
                </a>
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="bg-white/90 text-gray-800 px-6 py-3 rounded-lg font-semibold shadow-sm hover:bg-white transition">
                        Особистий кабінет
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="bg-white/90 text-gray-800 px-6 py-3 rounded-lg font-semibold shadow-sm hover:bg-white transition">
                        Увійти
                    </a>
                    <a href="{{ route('register') }}"
                       class="border border-blue-600 bg-white/60 text-blue-700 px-6 py-3 rounded-lg font-semibold hover:bg-white transition">
                        Реєстрація
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Актуальні заходи з бази даних -->
    <section>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Найближчі актуальні заходи</h2>
            <a href="{{ route('items.index') }}" class="text-blue-600 font-semibold hover:underline text-sm">
                Усі заходи →
            </a>
        </div>

        @if($latestItems->isEmpty())
            <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-600">
                Наразі запланованих актуальних заходів немає.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($latestItems as $item)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden flex flex-col justify-between border-t-4 border-blue-600">
                        <div>
                            @if($item->image_path)
                                <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}"
                                     class="w-full h-40 object-cover">
                            @endif
                            <div class="p-6">
                                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">
                                    {{ $item->category?->name ?? 'Без категорії' }}
                                </span>
                                <h3 class="text-xl font-bold mt-2 text-gray-900">{{ $item->title }}</h3>
                                <p class="text-gray-600 mt-2 text-sm">
                                    {{ \Illuminate\Support\Str::limit($item->description, 100) }}
                                </p>
                                <p class="text-xs text-gray-500 mt-3">
                                    <strong>Початок:</strong> {{ $item->starts_at?->format('d.m.Y H:i') }}
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6">
                            <a href="{{ route('items.show', $item->id) }}"
                               class="inline-block text-center w-full bg-blue-50 text-blue-700 font-medium py-2 rounded-lg hover:bg-blue-100 transition">
                                Детальніше →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
