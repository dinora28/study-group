@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-blue-900 mb-6">Створення нового об'єкта</h1>

    <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-md p-8 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Назва заходу / об'єкта</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Категорія</label>
                <select name="category_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Статус</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                    <option value="published" @selected(old('status') == 'published')>Опубліковано (published)</option>
                    <option value="draft" @selected(old('status') == 'draft')>Чернетка (draft)</option>
                    <option value="archived" @selected(old('status') == 'archived')>Архівовано (archived)</option>
                </select>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Початок</label>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                @error('starts_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Завершення</label>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                @error('ends_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Кількість місць</label>
                <input type="number" name="capacity" value="{{ old('capacity', 20) }}" min="1" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                @error('capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Зображення (JPEG, PNG, WebP до 2 МБ)</label>
            <input type="file" name="image" accept="image/jpeg, image/png, image/webp" class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-gray-50">
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Повний опис</label>
            <textarea name="description" rows="4" required class="w-full border border-gray-300 rounded-lg px-4 py-2">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('admin.items.index') }}" class="bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg font-medium hover:bg-gray-300 transition">Скасувати</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">Зберегти об'єкт</button>
        </div>
    </form>
</div>
@endsection