<?php

namespace App\Http\Controllers;

use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $latestItems = Item::with('category')
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('latestItems'));
    }
}
