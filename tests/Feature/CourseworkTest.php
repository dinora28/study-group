<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseworkTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_page_opens_successfully(): void
    {
        $response = $this->get('/items');
        $response->assertStatus(200);
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_user_can_apply_and_cancel_application(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Спорт', 'slug' => 'sport']);
        $item = Item::create([
            'title' => 'Тестовий захід',
            'description' => 'Опис тестового заходу',
            'category_id' => $category->id,
            'user_id' => $user->id,
            'capacity' => 10,
            'status' => 'published',
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(6),
        ]);

        // Подання заявки
        $this->actingAs($user)
            ->post(route('applications.store', $item))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'active',
        ]);

        // Скасування заявки
        $this->actingAs($user)
            ->delete(route('applications.destroy', $item))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'cancelled',
        ]);
    }
}