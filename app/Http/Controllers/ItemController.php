<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Item::with(['category', 'user'])
            ->where('status', 'published');

        // 1. Пошук за назвою
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 2. Фільтрація за категорією
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Фільтрація за діапазоном дат початку
        if ($request->filled('date_from')) {
            $query->whereDate('starts_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('starts_at', '<=', $request->date_to);
        }

        // 4. Пагінація по 9 об'єктів зі збереженням параметрів пошуку
        $items = $query->latest()->paginate(9)->withQueryString();

        return view('items.index', compact('items', 'categories'));
    }

    public function show($id)
    {
        $item = Item::with(['category', 'user', 'applications'])->findOrFail($id);

        return view('items.show', compact('item'));
    }
}