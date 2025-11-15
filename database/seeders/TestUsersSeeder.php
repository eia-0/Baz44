<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('password123'),
                'role' => 'admin'
            ]
        );

        User::updateOrCreate(
            ['email' => 'seller@test.com'],
            [
                'name' => 'Продавец',
                'password' => Hash::make('password123'), 
                'role' => 'seller'
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@test.com'],
            [
                'name' => 'Покупатель',
                'password' => Hash::make('password123'),
                'role' => 'user'
            ]
        );

        echo "Тестовые пользователи обновлены!\n";
    }
}