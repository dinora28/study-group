@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <section class="bg-gradient-to-br from-blue-900 to-blue-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold mb-4">Часті запитання</h1>
            <p class="text-blue-100 text-lg max-w-3xl">
                Відповіді на найпопулярніші питання про портал та групу С-55.
            </p>
        </div>
    </section>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-4">
        @php
            $faqs = [
                ['q' => 'Як подати заявку на захід?', 'a' => 'Відкрийте сторінку заходу в каталозі та натисніть «Подати заявку». Потрібна авторизація.'],
                ['q' => 'Скільки місць можна зайняти?', 'a' => 'Кількість місць визначається для кожного заходу окремо.'],
                ['q' => 'Як скасувати заявку?', 'a' => 'У особистому кабінеті або на сторінці заходу натисніть «Скасувати заявку».'],
                ['q' => 'Хто може додавати нові заходи?', 'a' => 'Лише адміністратор через адмін-панель.'],
                ['q' => 'Чи можна переглядати заходи без реєстрації?', 'a' => 'Так, каталог доступний усім відвідувачам.'],
            ];
        @endphp

        @foreach($faqs as $faq)
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-blue-900 mb-2">{{ $faq['q'] }}</h3>
                <p class="text-gray-600 text-sm">{{ $faq['a'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
