<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @if(view()->exists('layouts.navigation'))
                @include('layouts.navigation')
            @endif

            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
{{ $slot ?? '' }}
@yield('content')
            </main>

            <footer class="bg-white border-t border-gray-200 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-500">
                            Група С-55 • 2026
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-sm">
                            <a href="{{ route('about') }}" class="text-gray-600 hover:text-blue-700">Про групу</a>
                            <a href="{{ route('gallery') }}" class="text-gray-600 hover:text-blue-700">Галерея</a>
                            <a href="{{ route('contacts') }}" class="text-gray-600 hover:text-blue-700">Контакти</a>
                            <a href="{{ route('faq') }}" class="text-gray-600 hover:text-blue-700">FAQ</a>
                            <a href="{{ route('items.index') }}" class="text-gray-600 hover:text-blue-700">Каталог</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>