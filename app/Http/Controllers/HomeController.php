<?php

namespace App\Http\Controllers;

use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $latestItems = Item::with('category')
            ->where('status', 'published')
            ->where('starts_at', '>', now())
            ->latest()
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('home', compact('latestItems'));
    }
}
