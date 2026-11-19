<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->withCount('applications')->latest()->get();
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    // Використовуємо StoreItemRequest для валідації
    public function store(StoreItemRequest $request)
    {
        $data = $request->validated();
$data['user_id'] = auth()->id(); // Прив'язуємо об'єкт до поточного користувача

        // Якщо завантажено картинку — зберігаємо її
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        Item::create($data);

        return redirect()->route('admin.items.index')
            ->with('success', 'Новий об\'єкт успішно створено!');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'user', 'applications.user']);
        return view('admin.items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    // Використовуємо UpdateItemRequest для валідації
    public function update(UpdateItemRequest $request, Item $item)
    {
        $data = $request->validated();

        // Якщо завантажено нову картинку — видаляємо стару і зберігаємо нову
        if ($request->hasFile('image')) {
            if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
                Storage::disk('public')->delete($item->image_path);
            }
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('admin.items.index')
            ->with('success', 'Зміни успішно збережено!');
    }

    public function destroy(Item $item)
    {
        if ($item->applications()->exists()) {
            $item->update(['status' => 'archived']);
            return redirect()->route('admin.items.index')
                ->with('error', 'Об\'єкт вже має подані заявки! Фізичне видалення заборонено — переведено у статус "Архівовано".');
        }

        // Якщо об'єкт видаляється фізично, видаляємо і його картинку
        if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return redirect()->route('admin.items.index')
            ->with('success', 'Об\'єкт успішно видалено з бази даних!');
    }
}