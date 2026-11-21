<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $item = $this->route('item');$activeCount = $item ? $item->applications()->where('status', 'active')->count() : 0;

        return [
            'title' => 'required|string|min:5|max:150',
            'description' => 'required|string|min:20|max:5000',
            'category_id' => 'required|exists:categories,id',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'capacity' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
                function (string $attribute, mixed$value, \Closure $fail) use ($activeCount) {
                    if ((int) $value <$activeCount) {
                        $fail("Кількість місць не може бути меншою за кількість активних заявок ({$activeCount}).");
                    }
                },
            ],
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'status' => 'required|in:draft,published,archived',
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'Назва має містити мінімум 5 символів.',
            'description.min' => 'Опис має містити мінімум 20 символів.',
            'ends_at.after' => 'Дата завершення має бути пізніше дати початку.',
            'image.max' => 'Розмір зображення не повинен перевищувати 2 МБ.',
            'image.mimes' => 'Формат зображення має бути JPEG, PNG або WebP.',
        ];
    }
}
