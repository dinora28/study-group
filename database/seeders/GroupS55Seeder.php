<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class GroupS55Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'dianadm26092007@gmail.com'],
            [
                'name' => 'Діана',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );
        $admin->update(['role' => 'admin']);

        User::where('email', '!=', 'dianadm26092007@gmail.com')->update(['role' => 'user']);

        $student = User::firstOrCreate(
            ['email' => 'cadet@kpi.ua'],
            [
                'name' => 'Курсант групи С-55',
                'password' => bcrypt('password'),
            ]
        );

        $categories = [
            'study' => Category::firstOrCreate(['slug' => 'study'], ['name' => 'Навчальні дисципліни']),
            'events' => Category::firstOrCreate(['slug' => 'events'], ['name' => 'Спільні заходи']),
            'org' => Category::firstOrCreate(['slug' => 'org'], ['name' => 'Організаційні збори']),
            'sport' => Category::firstOrCreate(['slug' => 'sport'], ['name' => 'Спорт і туризм']),
        ];

        $items = [
            [
                'category' => 'study',
                'title' => 'Консультація з баз даних Oracle',
                'description' => 'Підготовка до захисту лабораторних з Oracle 19c та побудови ER-діаграм в ERwin Data Modeler.',
                'starts_at' => now()->addDays(3),
                'ends_at' => now()->addDays(3)->addHours(2),
                'capacity' => 25,
            ],
            [
                'category' => 'study',
                'title' => 'Підготовка до мережевих технологій',
                'description' => 'Розбір тем з курсу комп\'ютерних мереж: модель OSI, TCP/IP, налаштування маршрутизаторів.',
                'starts_at' => now()->addDays(6),
                'ends_at' => now()->addDays(6)->addHours(2),
                'capacity' => 30,
            ],
            [
                'category' => 'study',
                'title' => 'Консультація з об\'єктно-орієнтованого програмування',
                'description' => 'Розбір класів, наслідування, поліморфізму та патернів проєктування на прикладах C++.',
                'starts_at' => now()->addDays(9),
                'ends_at' => now()->addDays(9)->addHours(2),
                'capacity' => 20,
            ],
            [
                'category' => 'study',
                'title' => 'Семінар з веб-розробки',
                'description' => 'Основи Laravel, маршрутизація, Eloquent ORM та створення REST API.',
                'starts_at' => now()->addDays(12),
                'ends_at' => now()->addDays(12)->addHours(3),
                'capacity' => 25,
            ],
            [
                'category' => 'events',
                'title' => 'Спільний виїзд на ВДНГ',
                'description' => 'Відпочинок всією групою: ковзанка, фотосесія та спільний обід.',
                'starts_at' => now()->addDays(5),
                'ends_at' => now()->addDays(5)->addHours(4),
                'capacity' => 30,
            ],
            [
                'category' => 'events',
                'title' => 'Кіновечір у гуртожитку №12 КПІ',
                'description' => 'Перегляд фільму з попкорном та обговоренням у кімнаті відпочинку.',
                'starts_at' => now()->addDays(8),
                'ends_at' => now()->addDays(8)->addHours(3),
                'capacity' => 20,
            ],
            [
                'category' => 'sport',
                'title' => 'Спортивний турнір з волейболу',
                'description' => 'Міжгруповий турнір з волейболу в спортивному залі університету.',
                'starts_at' => now()->addDays(10),
                'ends_at' => now()->addDays(10)->addHours(3),
                'capacity' => 24,
            ],
            [
                'category' => 'sport',
                'title' => 'Похід у гори Карпати',
                'description' => 'Дводенний похід групою з ночівлею в наметах та відвідуванням водоспаду.',
                'starts_at' => now()->addDays(20),
                'ends_at' => now()->addDays(21),
                'capacity' => 15,
            ],
            [
                'category' => 'org',
                'title' => 'Розподіл нарядів у гуртожитку №12 КПІ',
                'description' => 'Збори в гуртожитку №12 КПІ: узгодження розкладу нарядів курсантів 2 курсу на поточний місяць.',
                'starts_at' => now()->addDays(7),
                'ends_at' => now()->addDays(7)->addHours(1),
                'capacity' => 15,
            ],
            [
                'category' => 'org',
                'title' => 'Збори старост групи',
                'description' => 'Планування сесії, обговорення організаційних питань та розподіл обов\'язків.',
                'starts_at' => now()->addDays(14),
                'ends_at' => now()->addDays(14)->addHours(2),
                'capacity' => 10,
            ],
        ];

        foreach ($items as $data) {
            Item::firstOrCreate(
                ['title' => $data['title']],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'user_id' => $admin->id,
                    'description' => $data['description'],
                    'starts_at' => $data['starts_at'],
                    'ends_at' => $data['ends_at'],
                    'capacity' => $data['capacity'],
                    'status' => 'published',
                ]
            );
        }

        // Демонстраційна заявка
        $firstItem = Item::where('title', 'Консультація з баз даних Oracle')->first();
        if ($firstItem) {
            Application::firstOrCreate(
                ['user_id' => $student->id, 'item_id' => $firstItem->id],
                ['status' => 'active']
            );
        }
    }
}
