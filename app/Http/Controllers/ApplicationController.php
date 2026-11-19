<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApplicationController extends Controller
{
    // Подання заявки або повторна активація скасованої
    public function store(Item $item)
    {
        $userId = Auth::id();

        if (!$userId) {
            return redirect()->route('login')->with('error', 'Для подання заявки необхідно увійти в систему.');
        }

        return DB::transaction(function () use ($item, $userId) {
            // Блокуємо запис об'єкта від одночасних запитів
            $lockedItem = Item::where('id', $item->id)->lockForUpdate()->first();

            // 1. Перевірка статусу (має бути опублікований)
            if ($lockedItem->status !== 'published') {
                return back()->with('error', 'Цей об\'єкт недоступний для подання заявок.');
            }

            // 2. Перевірка дати початку (ще не настала)
            $startDate = $lockedItem->starts_at ?? $lockedItem->start_date ?? null;
            if ($startDate && Carbon::parse($startDate)->isPast()) {
                return back()->with('error', 'Реєстрацію закрито, оскільки захід уже розпочався.');
            }

            // 3. Перевірка наявності заявки від цього користувача
            $application = Application::where('user_id', $userId)
                ->where('item_id', $lockedItem->id)
                ->first();

            if ($application && $application->status === 'active') {
                return back()->with('error', 'Ви вже подали активну заявку на цей об\'єкт.');
            }

            // 4. Перевірка наявності вільних місць
            $activeApplicationsCount = $lockedItem->applications()
                ->where('status', 'active')
                ->count();

            if ($activeApplicationsCount >= $lockedItem->capacity) {
                return back()->with('error', 'Вибачте, на цей об\'єкт більше немає вільних місць.');
            }

            // 5. Збереження нової заявки або повторна активація скасованої
            if ($application && $application->status === 'cancelled') {
                $application->update(['status' => 'active']);
            } else {
                Application::create([
                    'user_id' => $userId,
                    'item_id' => $lockedItem->id,
                    'status' => 'active',
                ]);
            }

            return back()->with('success', 'Заявку успішно подано!');
        });
    }

    // Скасування заявки
    public function destroy(Item $item)
    {
        $application = Application::where('user_id', Auth::id())
            ->where('item_id', $item->id)
            ->where('status', 'active')
            ->first();

        if ($application) {
            $application->update(['status' => 'cancelled']);
            return back()->with('success', 'Заявку скасовано.');
        }

        return back()->with('error', 'Активну заявку не знайдено.');
    }
}