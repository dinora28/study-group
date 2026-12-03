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

        <div x-data="{ photoUrl: null, photoName: '' }">
            <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">
                Фотографія об'єкта <span class="font-normal text-gray-500">(необов'язково, JPEG/PNG/WebP до 5 МБ)</span>
            </label>
            <div class="flex flex-wrap items-center gap-4 rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4">
                <div class="h-20 w-28 shrink-0 overflow-hidden rounded-lg bg-blue-100 flex items-center justify-center">
                    <template x-if="photoUrl">
                        <img :src="photoUrl" alt="Попередній перегляд фото" class="h-full w-full object-cover">
                    </template>
                    <svg x-show="!photoUrl" class="h-8 w-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.407-1.407a2.25 2.25 0 013.182 0l2.61 2.61M3 19.5h18M8.25 8.25h.008v.008H8.25v-.008z" />
                    </svg>
                </div>
                <div class="min-w-[180px] flex-1">
                    <label for="image" class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">
                        Обрати фотографію
                    </label>
                    <input id="image" name="image" type="file" accept="image/jpeg, image/png, image/webp" class="sr-only"
                           @change="photoName = $event.target.files[0]?.name || ''; photoUrl = photoName ? URL.createObjectURL($event.target.files[0]) : null">
                    <p class="mt-2 text-xs text-gray-500" x-text="photoName || 'Файл ще не обрано'"></p>
                </div>
            </div>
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