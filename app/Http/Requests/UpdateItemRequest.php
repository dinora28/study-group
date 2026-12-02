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
        $item = $this->route('item');
        $activeCount = $item ? $item->applications()->where('status', 'active')->count() : 0;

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
                function (string $attribute, mixed $value, \Closure $fail) use ($activeCount) {
                    if ((int) $value < $activeCount) {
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
            'title.required' => 'Поле «Назва» є обов\'язковим.',
            'title.min' => 'Назва має містити щонайменше 5 символів.',
            'title.max' => 'Назва не може перевищувати 150 символів.',
            'description.required' => 'Поле «Опис» є обов\'язковим.',
            'description.min' => 'Опис має містити щонайменше 20 символів.',
            'description.max' => 'Опис не може перевищувати 5000 символів.',
            'category_id.required' => 'Оберіть категорію.',
            'category_id.exists' => 'Обраної категорії не існує.',
            'starts_at.required' => 'Вкажіть дату та час початку.',
            'ends_at.required' => 'Вкажіть дату та час завершення.',
            'ends_at.after' => 'Дата завершення має бути пізніше дати початку.',
            'capacity.required' => 'Вкажіть кількість місць.',
            'capacity.integer' => 'Кількість місць має бути цілим числом.',
            'capacity.min' => 'Кількість місць має бути не менше 1.',
            'capacity.max' => 'Кількість місць не може перевищувати 10000.',
            'image.image' => 'Завантажений файл має бути зображенням.',
            'image.mimes' => 'Формат зображення має бути JPEG, PNG або WebP.',
            'image.max' => 'Розмір зображення не повинен перевищувати 2 МБ.',
            'status.in' => 'Некоректний статус об\'єкта.',
        ];
    }
}
