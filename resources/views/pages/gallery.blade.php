@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <section class="bg-gradient-to-br from-blue-900 to-blue-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold mb-4">Галерея</h1>
            <p class="text-blue-100 text-lg max-w-3xl">
                Фотографії з життя та заходів групи С-55.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($images->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm p-10 text-center text-gray-600">
                Фотографій поки немає.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($images as $image)
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 hover:shadow-md transition">
                        <img src="{{ $image }}" alt="Фото групи С-55" class="w-full h-56 object-cover" loading="lazy">
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
