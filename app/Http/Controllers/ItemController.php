<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Item::with(['category', 'user'])
            ->withCount([
                'applications as active_applications_count' => function ($q) {
                    $q->where('status', 'active');
                },
            ])
            ->where('status', 'published');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('starts_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('starts_at', '<=', $request->date_to);
        }

        // Спочатку щойно створені об'єкти (created_at, а потім id — на випадок однакового часу)
        $items = $query->latest()->orderByDesc('id')->paginate(9)->withQueryString();

        return view('items.index', compact('items', 'categories'));
    }

    public function show($id)
    {
        $item = Item::with(['category', 'user'])->findOrFail($id);

        if ($item->status === 'draft' && auth()->user()?->role !== 'admin') {
            abort(404);
        }

        $activeApplicationsCount = $item->applications()->where('status', 'active')->count();
        $freeSeats = max(0, $item->capacity - $activeApplicationsCount);
        $hasActiveApplication = auth()->check()
            ? $item->applications()->where('user_id', auth()->id())->where('status', 'active')->exists()
            : false;

        return view('items.show', compact('item', 'activeApplicationsCount', 'freeSeats', 'hasActiveApplication'));
    }
}