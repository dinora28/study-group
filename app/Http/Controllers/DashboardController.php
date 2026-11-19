<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Отримуємо авторизованого користувача
        $user = Auth::user();

        // Отримуємо ТІЛЬКИ його заявки через Eloquent-зв'язок (чужі недоступні)
        $applications = $user->applications()
            ->with('item')
            ->latest()
            ->get();

        return view('dashboard', compact('user', 'applications'));
    }
}