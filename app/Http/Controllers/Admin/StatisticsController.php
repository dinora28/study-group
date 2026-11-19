<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\User;
use App\Models\Application;

class StatisticsController extends Controller
{
    // Сторінка загальної статистики
    public function index()
    {
        $totalItems = Item::count();
        $publishedItems = Item::where('status', 'published')->count();
        $totalUsers = User::count();
        $activeApplications = Application::where('status', 'active')->count();

        // Топ-5 об'єктів за кількістю активних заявок
        $topItems = Item::withCount([
                'applications as active_applications_count' => function ($query) {
                    $query->where('status', 'active');
                }
            ])
            ->orderByDesc('active_applications_count')
            ->take(5)
            ->get();

        return view('admin.statistics', compact(
            'totalItems',
            'publishedItems',
            'totalUsers',
            'activeApplications',
            'topItems'
        ));
    }

    // Перегляд списку заявок на конкретний об'єкт
    public function applications(Item $item)
    {
        $applications = $item->applications()
            ->with('user')
            ->latest()
            ->get();

        return view('admin.applications', compact('item', 'applications'));
    }
}