<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Смартфоны', 'slug' => 'smartphones', 'description' => 'Мобильные телефоны и смартфоны'],
            ['name' => 'Ноутбуки', 'slug' => 'laptops', 'description' => 'Портативные компьютеры'],
            ['name' => 'Наушники', 'slug' => 'headphones', 'description' => 'Наушники и гарнитуры'],
            ['name' => 'Аксессуары', 'slug' => 'accessories', 'description' => 'Аксессуары для техники'],
        ];

        foreach ($categories as $category) {
            // Проверяем существует ли категория с таким slug
            $existingCategory = Category::where('slug', $category['slug'])->first();
            
            if (!$existingCategory) {
                Category::create($category);
            }
        }
    }
}