@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <section class="bg-gradient-to-br from-blue-900 to-blue-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold mb-4">Про групу С-55</h1>
            <p class="text-blue-100 text-lg max-w-3xl">
                Група С-55 — це спільнота курсантів 2 курсу, об'єднаних навчанням, розвитком та взаємопідтримкою.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        <section class="bg-white rounded-2xl shadow-sm p-8">
            <h2 class="text-2xl font-bold text-blue-900 mb-4">Наша мета</h2>
            <p class="text-gray-700 leading-relaxed">
                Ми прагнемо створити зручне середовище для організації навчального процесу, спільних заходів,
                консультацій та життя групи. Портал допомагає залишатися в курсі подій, записуватися на заходи
                та підтримувати зв'язок між курсантами.
            </p>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl shadow-sm p-6 border-t-4 border-blue-600">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Навчання</h3>
                <p class="text-gray-600 text-sm">Консультації з дисциплін, підготовка до лабораторних та обмін знаннями.</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm p-6 border-t-4 border-green-600">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Дозвілля</h3>
                <p class="text-gray-600 text-sm">Спільні виїзди, кіновечори, спортивні турніри та інші події.</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm p-6 border-t-4 border-purple-600">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Організація</h3>
                <p class="text-gray-600 text-sm">Збори, планування сесії та розподіл нарядів у гуртожитку.</p>
            </div>
        </section>
    </div>
</div>
@endsection
