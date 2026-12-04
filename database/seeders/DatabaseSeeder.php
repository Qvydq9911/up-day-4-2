<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Room;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'login' => 'Admin26',
            'password' => Hash::make('Demo20'),
            'full_name' => 'Администратор Системы',
            'phone' => '8 (517) 916-88-44',
            'email' => 'admin@gaminga.arena.ru',
            'role' => 'admin'
        ]);

        Room::insert([
            ['title' => 'Аудитория', 'description' => 'Классическая аудитория с проектором', 'capacity' => 30],
            ['title' => 'Коворкинг', 'description' => 'Открытое пространство для командной работы', 'capacity' => 50],
            ['title' => 'Кинозал', 'description' => 'Мультимедийный зал с объемным звуком', 'capacity' => 100],
        ]);

        PaymentMethod::insert([
            ['title' => 'Наличные'],
            ['title' => 'Банковская карта'],
            ['title' => 'Безналичный расчет'],
        ]);
    }
}
