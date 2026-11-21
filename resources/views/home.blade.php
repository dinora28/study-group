@extends('layouts.app')

@section('content')
<!-- Hero -->
<section class="relative overflow-hidden text-white" style="background-image: url('/images/hero.jpg'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-blue-800/70 to-blue-700/60"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28">
        <div class="max-w-3xl">
            <span class="inline-block text-xs font-semibold uppercase tracking-widest text-blue-200 bg-white/10 px-3 py-1 rounded-full mb-5">
                Портал групи С-55
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                Портал групи С-55
            </h1>
            <p class="text-lg sm:text-xl text-blue-100 mb-8 max-w-2xl">
                Навчання, спільні заходи, консультації та організація життя групи — все в одному місці.
                Долучайся, обирай події та залишайся в курсі життя групи.
            </p>
            <a href="{{ url('/items') }}"
               class="inline-flex items-center gap-2 bg-white text-blue-900 font-semibold px-6 py-3 rounded-xl shadow-lg hover:bg-blue-50 hover:shadow-xl transition-all duration-200">
                Перейти до каталогу
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
    </div>
</section>

<div class="bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
        <!-- Про групу -->
        <section>
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-blue-900">Про групу С-55</h2>
                <p class="text-gray-600 mt-3 max-w-2xl mx-auto">
                    Наша група об'єднує курсантів 2 курсу навколо навчання, розвитку та спільного дозвілля.
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $features = [
                        ['title' => 'Навчальні консультації', 'desc' => 'Підготовка до лабораторних, консультації з дисциплін та обмін знаннями.', 'iconBg' => 'bg-blue-100', 'iconText' => 'text-blue-700'],
                        ['title' => 'Спільне дозвілля', 'desc' => 'Виїзди, кіновечори, спортивні турніри та інші події групи.', 'iconBg' => 'bg-green-100', 'iconText' => 'text-green-700'],
                        ['title' => 'Організаційні збори', 'desc' => 'Збори старост, планування сесії та розподіл нарядів.', 'iconBg' => 'bg-purple-100', 'iconText' => 'text-purple-700'],
                        ['title' => 'Зручний запис онлайн', 'desc' => 'Подання заявок на заходи в один клік через особистий кабінет.', 'iconBg' => 'bg-indigo-100', 'iconText' => 'text-indigo-700'],
                    ];
                @endphp
                @foreach($features as $feature)
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-200">
                        <div class="w-12 h-12 rounded-xl {{ $feature['iconBg'] }} {{ $feature['iconText'] }} flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-sm text-gray-600">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Найближчі заходи -->
        <section>
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-blue-900">Найближчі заходи</h2>
                <a href="{{ url('/items') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900 hover:underline">
                    Усі заходи →
                </a>
            </div>

            @if($latestItems->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm p-10 text-center text-gray-600">
                    <p class="text-lg font-medium mb-2">Зараз немає опублікованих заходів.</p>
                    <p class="text-sm">Завітайте пізніше або перегляньте каталог.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($latestItems as $item)
                        <article class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition-all duration-200">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-700 bg-blue-50 px-3 py-1 rounded-full">
                                        {{ $item->category->name ?? 'Без категорії' }}
                                    </span>
                                    @if($item->starts_at)
                                        <span class="text-xs text-gray-500">
                                            {{ $item->starts_at->format('d.m.Y') }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $item->title }}</h3>
                                <p class="text-gray-600 text-sm mb-4">
                                    {{ \Illuminate\Support\Str::limit($item->description, 90) }}
                                </p>
                            </div>
                            <a href="{{ url('/items/' . $item->id) }}"
                               class="inline-block text-center mt-2 w-full bg-blue-50 text-blue-700 font-medium py-2 rounded-lg hover:bg-blue-100 transition">
                                Детальніше
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>

@endsection
