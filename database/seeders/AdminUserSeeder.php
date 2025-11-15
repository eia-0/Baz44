<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Сначала удалим старых пользователей чтобы избежать дублей
        User::where('email', 'admin@mail.ru')->delete();
        User::where('email', 'seller@mail.ru')->delete();
        User::where('email', 'user@mail.ru')->delete();

        // Создаем администратора
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@mail.ru',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // Создаем продавца
        User::create([
            'name' => 'Продавец Иванов',
            'email' => 'seller@mail.ru',
            'password' => Hash::make('123456'),
            'role' => 'seller',
        ]);

        // Создаем обычного пользователя
        User::create([
            'name' => 'Тестовый Пользователь',
            'email' => 'user@mail.ru',
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);

        // Дополнительные тестовые пользователи
        User::create([
            'name' => 'Мария Петрова',
            'email' => 'maria@mail.ru',
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Алексей Смирнов',
            'email' => 'alex@mail.ru',
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);
    }
}