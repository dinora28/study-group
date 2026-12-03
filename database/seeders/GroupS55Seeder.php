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

        $student1 = User::firstOrCreate(
            ['email' => 'cadet@kpi.ua'],
            [
                'name' => 'Курсант Олександр Коваленко',
                'password' => bcrypt('password'),
                'role' => 'user',
            ]
        );

        $student2 = User::firstOrCreate(
            ['email' => 'cadet2@kpi.ua'],
            [
                'name' => 'Курсант Максим Бондаренко',
                'password' => bcrypt('password'),
                'role' => 'user',
            ]
        );

        $student3 = User::firstOrCreate(
            ['email' => 'cadet3@kpi.ua'],
            [
                'name' => 'Курсантка Анна Шевченко',
                'password' => bcrypt('password'),
                'role' => 'user',
            ]
        );

        $categories = [
            'study' => Category::firstOrCreate(['slug' => 'study'], ['name' => 'Навчальні дисципліни']),
            'events' => Category::firstOrCreate(['slug' => 'events'], ['name' => 'Спільні заходи']),
            'org' => Category::firstOrCreate(['slug' => 'org'], ['name' => 'Організаційні збори']),
            'sport' => Category::firstOrCreate(['slug' => 'sport'], ['name' => 'Спорт і туризм']),
        ];

        $itemsData = [
            [
                'category' => 'study',
                'title' => 'Консультація з баз даних Oracle',
                'description' => 'Підготовка до захисту лабораторних робіт з Oracle 19c та побудови ER-діаграм в ERwin Data Modeler для курсантів 2 курсу.',
                'starts_at' => now()->addDays(3),
                'ends_at' => now()->addDays(3)->addHours(2),
                'capacity' => 25,
                'status' => 'published',
            ],
            [
                'category' => 'study',
                'title' => 'Підготовка до мережевих технологій',
                'description' => 'Розбір тем із курсу комп\'ютерних мереж: модель OSI, TCP/IP, VLAN та налаштування маршрутизаторів у Cisco Packet Tracer.',
                'starts_at' => now()->addDays(6),
                'ends_at' => now()->addDays(6)->addHours(2),
                'capacity' => 30,
                'status' => 'published',
            ],
            [
                'category' => 'study',
                'title' => 'Консультація з об\'єктно-орієнтованого програмування',
                'description' => 'Розбір класів, наслідування, поліморфізму та патернів проєктування на практичних прикладах C++.',
                'starts_at' => now()->addDays(9),
                'ends_at' => now()->addDays(9)->addHours(2),
                'capacity' => 20,
                'status' => 'published',
            ],
            [
                'category' => 'study',
                'title' => 'Семінар з веб-розробки на Laravel',
                'description' => 'Основи Laravel, маршрутизація, Eloquent ORM, Blade-шаблони та валідація форм для курсового проєкту.',
                'starts_at' => now()->addDays(12),
                'ends_at' => now()->addDays(12)->addHours(3),
                'capacity' => 25,
                'status' => 'published',
            ],
            [
                'category' => 'events',
                'title' => 'Спільний виїзд на ВДНГ',
                'description' => 'Відпочинок усією групою С-55: ковзанка, фотосесія та спільний обід у вихідний день.',
                'starts_at' => now()->addDays(5),
                'ends_at' => now()->addDays(5)->addHours(4),
                'capacity' => 30,
                'status' => 'published',
            ],
            [
                'category' => 'events',
                'title' => 'Кіновечір у гуртожитку №12 КПІ',
                'description' => 'Перегляд фільму з попкорном та обговоренням у кімнаті відпочинку для курсантів 2 курсу.',
                'starts_at' => now()->addDays(8),
                'ends_at' => now()->addDays(8)->addHours(3),
                'capacity' => 20,
                'status' => 'published',
            ],
            [
                'category' => 'sport',
                'title' => 'Спортивний турнір з волейболу',
                'description' => 'Міжгруповий турнір з волейболу в спортивному залі університету між навчальними групами.',
                'starts_at' => now()->addDays(10),
                'ends_at' => now()->addDays(10)->addHours(3),
                'capacity' => 24,
                'status' => 'published',
            ],
            [
                'category' => 'sport',
                'title' => 'Похід у гори Карпати',
                'description' => 'Дводенний похід групою з ночівлею в наметах, підйомом на вершину та відвідуванням водоспаду.',
                'starts_at' => now()->addDays(20),
                'ends_at' => now()->addDays(21),
                'capacity' => 15,
                'status' => 'published',
            ],
            [
                'category' => 'org',
                'title' => 'Розподіл нарядів у гуртожитку №12 КПІ',
                'description' => 'Збори в гуртожитку №12 КПІ: узгодження розкладу нарядів курсантів 2 курсу на поточний місяць.',
                'starts_at' => now()->addDays(7),
                'ends_at' => now()->addDays(7)->addHours(1),
                'capacity' => 15,
                'status' => 'published',
            ],
            [
                'category' => 'org',
                'title' => 'Збори старост групи С-55',
                'description' => 'Планування зимової сесії, обговорення організаційних питань та розподіл обов\'язків у групі.',
                'starts_at' => now()->addDays(14),
                'ends_at' => now()->addDays(14)->addHours(2),
                'capacity' => 10,
                'status' => 'published',
            ],
            [
                'category' => 'study',
                'title' => 'Практикум із військової топографії',
                'description' => 'Робота з топографічними картами, визначення координат та орієнтування на місцевості.',
                'starts_at' => now()->addDays(16),
                'ends_at' => now()->addDays(16)->addHours(2),
                'capacity' => 18,
                'status' => 'published',
            ],
            [
                'category' => 'events',
                'title' => 'Інтелектуальна вікторина групи С-55',
                'description' => 'Командна вікторина з кібербезпеки, історії ІТ та логічних задач серед курсантів курсу.',
                'starts_at' => now()->addDays(18),
                'ends_at' => now()->addDays(18)->addHours(2),
                'capacity' => 20,
                'status' => 'published',
            ],
            [
                'category' => 'sport',
                'title' => 'Тренінг з тактичної медицини (мала  група)',
                'description' => 'Інтенсивне практичне заняття з надання домедичної допомоги в обмеженій групі до 3 учасників.',
                'starts_at' => now()->addDays(4),
                'ends_at' => now()->addDays(4)->addHours(2),
                'capacity' => 3, // Повністю заповнений об'єкт (3 з 3)
                'status' => 'published',
            ],
            [
                'category' => 'org',
                'title' => 'Чернетка графіка консультацій на весну',
                'description' => 'Попередній план консультацій із профільних дисциплін, який ще перебуває на узгодженні.',
                'starts_at' => now()->addDays(30),
                'ends_at' => now()->addDays(30)->addHours(2),
                'capacity' => 20,
                'status' => 'draft',
            ],
            [
                'category' => 'events',
                'title' => 'Осінній збір групи (архів)',
                'description' => 'Завершений організаційний захід початку семестру, переведений в архів після проведення.',
                'starts_at' => now()->subDays(10),
                'ends_at' => now()->subDays(10)->addHours(2),
                'capacity' => 25,
                'status' => 'archived',
            ],
        ];

        $createdItems = [];
        foreach ($itemsData as $data) {
            $createdItems[$data['title']] = Item::firstOrCreate(
                ['title' => $data['title']],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'user_id' => $admin->id,
                    'description' => $data['description'],
                    'starts_at' => $data['starts_at'],
                    'ends_at' => $data['ends_at'],
                    'capacity' => $data['capacity'],
                    'status' => $data['status'],
                ]
            );
        }

        // 11 активних і 3 скасовані заявки (включно з повністю заповненим заходом на 3 місця)
        $applicationsData = [
            // Повністю заповнений об'єкт (3/3)
            [$student1, 'Тренінг з тактичної медицини (мала група)', 'active'],
            [$student2, 'Тренінг з тактичної медицини (мала група)', 'active'],
            [$student3, 'Тренінг з тактичної медицини (мала група)', 'active'],

            // Інші активні заявки
            [$student1, 'Консультація з баз даних Oracle', 'active'],
            [$student2, 'Консультація з баз даних Oracle', 'active'],
            [$student1, 'Підготовка до мережевих технологій', 'active'],
            [$student2, 'Підготовка до мережевих технологій', 'active'],
            [$student1, 'Консультація з об\'єктно-орієнтованого програмування', 'active'],
            [$student3, 'Консультація з об\'єктно-орієнтованого програмування', 'active'],
            [$student2, 'Семінар з веб-розробки на Laravel', 'active'],
            [$student3, 'Семінар з веб-розробки на Laravel', 'active'],

            // Скасовані заявки (3 шт.)
            [$student3, 'Консультація з баз даних Oracle', 'cancelled'],
            [$student1, 'Спільний виїзд на ВДНГ', 'cancelled'],
            [$student2, 'Спільний виїзд на ВДНГ', 'cancelled'],
        ];

        foreach ($applicationsData as [$user, $title, $status]) {
            if (isset($createdItems[$title])) {
                Application::updateOrCreate(
                    ['user_id' => $user->id, 'item_id' => $createdItems[$title]->id],
                    ['status' => $status]
                );
            }
        }
    }
}