<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        // Очищаем таблицу продуктов перед заполнением
        Product::query()->delete();

        $smartphonesId = Category::where('slug', 'smartphones')->first()->id;
        $laptopsId = Category::where('slug', 'laptops')->first()->id;
        $headphonesId = Category::where('slug', 'headphones')->first()->id;

        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Флагманский смартфон от Apple с продвинутой камерой',
                'price' => 89990,
                'image' => 'iphone15.jpg',
                'stock' => 10,
                'category_id' => $smartphonesId
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'description' => 'Мощный Android-смартфон с AMOLED дисплеем',
                'price' => 74990,
                'image' => 'galaxy-s24.jpg',
                'stock' => 15,
                'category_id' => $smartphonesId
            ],
            [
                'name' => 'MacBook Air M2',
                'description' => 'Легкий и мощный ноутбук от Apple',
                'price' => 129990,
                'image' => 'macbook-air.jpg',
                'stock' => 5,
                'category_id' => $laptopsId
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Беспроводные наушники с шумоподавлением',
                'price' => 29990,
                'image' => 'sony-wh1000xm5.jpg',
                'stock' => 20,
                'category_id' => $headphonesId
            ],
            [
                'name' => 'Xiaomi Redmi Note 13',
                'description' => 'Бюджетный смартфон с хорошей камерой',
                'price' => 24990,
                'image' => 'redmi-note13.jpg',
                'stock' => 25,
                'category_id' => $smartphonesId
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}