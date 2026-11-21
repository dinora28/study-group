<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseworkTest extends TestCase
{
    use RefreshDatabase;

    private function createItem(User $owner, array $overrides = []): Item
    {
        $category = Category::firstOrCreate(['slug' => 'sport'], ['name' => 'Спорт']);

        return Item::create(array_merge([
            'title' => 'Тестовий захід групи',
            'description' => 'Детальний опис тестового заходу довжиною понад двадцять символів.',
            'category_id' => $category->id,
            'user_id' => $owner->id,
            'capacity' => 10,
            'status' => 'published',
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(6),
        ], $overrides));
    }

    public function test_catalog_page_opens_successfully(): void
    {
        $this->get('/items')->assertStatus(200);
    }

    public function test_nonexistent_item_returns_404(): void
    {
        $this->get('/items/999999')->assertStatus(404);
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertStatus(200);
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get('/admin/items')->assertStatus(403);
    }

    public function test_admin_validation_rejects_invalid_item_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.items.store'), [
                'title' => 'Аб',
                'description' => 'Коротко',
                'capacity' => 0,
            ])
            ->assertSessionHasErrors(['title', 'description', 'category_id', 'starts_at', 'ends_at', 'capacity']);
    }

    public function test_item_with_applications_is_archived_instead_of_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $item = $this->createItem($admin);

        Application::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'));

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'status' => 'archived',
        ]);
    }

    public function test_user_can_apply_cancel_and_reactivate_application(): void
    {
        $user = User::factory()->create();
        $item = $this->createItem($user);

        // Подання
        $this->actingAs($user)
            ->post(route('applications.store', $item))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'active',
        ]);

        // Скасування
        $this->actingAs($user)
            ->delete(route('applications.destroy', $item))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'cancelled',
        ]);

        // Повторна активація без дубліката
        $this->actingAs($user)
            ->post(route('applications.store', $item))
            ->assertSessionHas('success');

        $this->assertEquals(1, Application::where('user_id', $user->id)->where('item_id', $item->id)->count());
        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'active',
        ]);
    }

    public function test_user_cannot_apply_when_capacity_is_full(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $item = $this->createItem($user1, ['capacity' => 1]);

        Application::create([
            'user_id' => $user1->id,
            'item_id' => $item->id,
            'status' => 'active',
        ]);

        $this->actingAs($user2)
            ->post(route('applications.store', $item))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('applications', [
            'user_id' => $user2->id,
            'item_id' => $item->id,
        ]);
    }
}