<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// --- НАШІ ПУБЛІЧНІ МАРШРУТИ ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [\App\Http\Controllers\PageController::class, 'about'])->name('about');
Route::get('/gallery', [\App\Http\Controllers\PageController::class, 'gallery'])->name('gallery');
Route::get('/contacts', [\App\Http\Controllers\PageController::class, 'contacts'])->name('contacts');
Route::get('/faq', [\App\Http\Controllers\PageController::class, 'faq'])->name('faq');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{id}', [ItemController::class, 'show'])->whereNumber('id')->name('items.show');

// --- НАША АДМІН-ПАНЕЛЬ ---
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::resource('items', AdminItemController::class);
});

// --- МАРШРУТИ СИСТЕМИ ВХОДУ (LARAVEL BREEZE) ---
Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
use App\Http\Controllers\ApplicationController;

// Маршрути для роботи з заявками (доступні лише авторизованим)
Route::middleware('auth')->group(function () {
    Route::post('/items/{item}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::delete('/items/{item}/apply', [ApplicationController::class, 'destroy'])->name('applications.destroy');
});
Route::get('/admin/statistics', [\App\Http\Controllers\Admin\StatisticsController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.statistics');

Route::get('/admin/items/{item}/applications', [\App\Http\Controllers\Admin\StatisticsController::class, 'applications'])
    ->middleware(['auth', 'admin'])
    ->name('admin.items.applications');