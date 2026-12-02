<?php

use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Публічні маршрути
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{id}', [ItemController::class, 'show'])->whereNumber('id')->name('items.show');

// Адміністративна панель
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::resource('items', AdminItemController::class);
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
    Route::get('/items/{item}/applications', [StatisticsController::class, 'applications'])->name('items.applications');
});

// Особистий кабінет, профіль та заявки
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/items/{item}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::delete('/items/{item}/apply', [ApplicationController::class, 'destroy'])->name('applications.destroy');
});

require __DIR__.'/auth.php';