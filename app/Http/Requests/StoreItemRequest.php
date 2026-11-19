<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:150', // 5-150 символів
            'description' => 'required|string|min:20|max:5000', // 20-5000 символів
            'category_id' => 'required|exists:categories,id', // Повинна існувати
            'starts_at' => 'required|date|after:now', // Майбутня дата для нового об'єкта
            'ends_at' => 'required|date|after:starts_at', // Пізніше дати початку
            'capacity' => 'required|integer|min:1|max:10000', // Від 1 до 10000
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048', // JPEG, PNG, WebP, до 2 МБ
            'status' => 'required|in:draft,published,archived',
        ];
    }
    
    public function messages(): array
    {
        return [
            'title.required' => 'Поле "Назва" є обов\'язковим.',
            'title.min' => 'Назва має містити мінімум 5 символів.',
            'starts_at.after' => 'Дата початку має бути у майбутньому.',
            'ends_at.after' => 'Дата завершення має бути пізніше дати початку.',
            'image.max' => 'Розмір зображення не повинен перевищувати 2 МБ.',
            'image.mimes' => 'Формат зображення має бути JPEG, PNG або WebP.',
        ];
    }
}
