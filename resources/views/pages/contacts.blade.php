@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <section class="bg-gradient-to-br from-blue-900 to-blue-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold mb-4">Контакти</h1>
            <p class="text-blue-100 text-lg max-w-3xl">
                Зв'яжіться з нами або залиште повідомлення.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl shadow-sm p-8">
            <h2 class="text-2xl font-bold text-blue-900 mb-4">Контактна інформація</h2>
            <ul class="space-y-3 text-gray-700">
                <li><span class="font-semibold">Група:</span> С-55</li>
                <li><span class="font-semibold">Email:</span> dianadm26092007@gmail.com</li>
                <li><span class="font-semibold">Місцезнаходження:</span> Університетський кампус, гуртожиток №12 КПІ</li>
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-8">
            <h2 class="text-2xl font-bold text-blue-900 mb-4">Написати нам</h2>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ім'я</label>
                    <input type="text" class="w-full border-gray-300 rounded-lg shadow-sm" placeholder="Ваше ім'я">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" class="w-full border-gray-300 rounded-lg shadow-sm" placeholder="example@mail.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Повідомлення</label>
                    <textarea rows="4" class="w-full border-gray-300 rounded-lg shadow-sm" placeholder="Ваше повідомлення"></textarea>
                </div>
                <button type="button" class="bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Відправити
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
