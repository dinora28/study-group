<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_home_page_displays_upcoming_published_items(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $item = $this->createItem($admin, ['title' => 'Актуальний захід групи С-55']);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee($item->title);
    }

    public function test_catalog_page_opens_successfully(): void
    {
        $this->get('/items')->assertStatus(200);
    }

    public function test_catalog_search_and_category_filter_work(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $catStudy = Category::create(['name' => 'Навчання', 'slug' => 'study']);
        $catEvents = Category::create(['name' => 'Заходи', 'slug' => 'events']);

        $this->createItem($admin, [
            'title' => 'Консультація з Oracle',
            'category_id' => $catStudy->id,
        ]);
        $this->createItem($admin, [
            'title' => 'Поїздка на ВДНГ',
            'category_id' => $catEvents->id,
        ]);

        $this->get('/items?search=Oracle&category_id=' . $catStudy->id)
            ->assertStatus(200)
            ->assertSee('Консультація з Oracle')
            ->assertDontSee('Поїздка на ВДНГ');
    }

    public function test_nonexistent_item_returns_404(): void
    {
        $this->get('/items/999999')->assertStatus(404);
    }

    public function test_guest_cannot_view_draft_item(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $draft = $this->createItem($admin, ['status' => 'draft']);

        $this->get('/items/' . $draft->id)->assertStatus(404);
    }

    public function test_new_registered_user_gets_user_role_by_default(): void
    {
        $this->post('/register', [
            'name' => 'Новий Курсант',
            'email' => 'newcadet@kpi.ua',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'newcadet@kpi.ua',
            'role' => 'user',
        ]);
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
        $this->actingAs($user)->get('/admin/statistics')->assertStatus(403);
    }

    public function test_admin_can_access_statistics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.statistics'))->assertStatus(200);
    }

    public function test_admin_can_upload_photo_when_creating_item(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Збори', 'slug' => 'org']);

        $this->actingAs($admin)
            ->post(route('admin.items.store'), [
                'title' => 'Захід із фотографією',
                'description' => 'Достатньо довгий опис нового тестового заходу для перевірки завантаження.',
                'category_id' => $category->id,
                'starts_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'ends_at' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i:s'),
                'capacity' => 15,
                'status' => 'published',
                'image' => UploadedFile::fake()->image('photo.jpg', 800, 600, 'jpeg'),
            ])
            ->assertRedirect(route('admin.items.index'));

        $item = Item::where('title', 'Захід із фотографією')->firstOrFail();

        $this->assertNotNull($item->image_path);
        Storage::disk('public')->assertExists($item->image_path);
    }

    public function test_new_item_appears_first_on_home_and_catalog(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Збори', 'slug' => 'org']);
        $this->createItem($admin, ['title' => 'Старий захід групи С-55']);

        $this->actingAs($admin)
            ->post(route('admin.items.store'), [
                'title' => 'Щойно створений захід С-55',
                'description' => 'Достатньо довгий опис нового тестового заходу для перевірки порядку.',
                'category_id' => $category->id,
                'starts_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
                'ends_at' => now()->addDays(3)->addHours(2)->format('Y-m-d H:i:s'),
                'capacity' => 15,
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.items.index'));

        $this->get('/')->assertSeeInOrder(['Щойно створений захід С-55', 'Старий захід групи С-55']);
        $this->get('/items')->assertSeeInOrder(['Щойно створений захід С-55', 'Старий захід групи С-55']);
        $this->actingAs($admin)->get(route('admin.items.index'))
            ->assertSeeInOrder(['Щойно створений захід С-55', 'Старий захід групи С-55']);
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

    public function test_admin_can_create_and_delete_item_without_applications(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Збори', 'slug' => 'org']);

        $this->actingAs($admin)
            ->post(route('admin.items.store'), [
                'title' => 'Новий тестовий захід',
                'description' => 'Достатньо довгий опис нового тестового заходу для перевірки CRUD.',
                'category_id' => $category->id,
                'starts_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'ends_at' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i:s'),
                'capacity' => 15,
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.items.index'));

        $item = Item::where('title', 'Новий тестовий захід')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'));

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_admin_cannot_reduce_capacity_below_active_applications(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $item = $this->createItem($admin, ['capacity' => 5]);

        Application::create(['user_id' => $user1->id, 'item_id' => $item->id, 'status' => 'active']);
        Application::create(['user_id' => $user2->id, 'item_id' => $item->id, 'status' => 'active']);

        $this->actingAs($admin)
            ->put(route('admin.items.update', $item), [
                'title' => $item->title,
                'description' => $item->description,
                'category_id' => $item->category_id,
                'starts_at' => $item->starts_at->format('Y-m-d H:i:s'),
                'ends_at' => $item->ends_at->format('Y-m-d H:i:s'),
                'capacity' => 1,
                'status' => 'published',
            ])
            ->assertSessionHasErrors('capacity');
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

    public function test_user_cannot_apply_when_capacity_is_full_or_archived(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $fullItem = $this->createItem($user1, ['capacity' => 1]);
        $archivedItem = $this->createItem($user1, ['status' => 'archived']);

        Application::create([
            'user_id' => $user1->id,
            'item_id' => $fullItem->id,
            'status' => 'active',
        ]);

        $this->actingAs($user2)
            ->post(route('applications.store', $fullItem))
            ->assertSessionHas('error');

        $this->actingAs($user2)
            ->post(route('applications.store', $archivedItem))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('applications', [
            'user_id' => $user2->id,
            'item_id' => $fullItem->id,
        ]);
        $this->assertDatabaseMissing('applications', [
            'user_id' => $user2->id,
            'item_id' => $archivedItem->id,
        ]);
    }
}