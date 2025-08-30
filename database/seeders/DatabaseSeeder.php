<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Создаем администратора
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Создаем категории и товары
        $categories = [
            'Электроника' => [
                'Смартфоны',
                'Ноутбуки',
                'Планшеты',
                'Наушники',
                'Часы',
                'Камеры'
            ],
            'Одежда' => [
                'Футболки',
                'Джинсы',
                'Кроссовки',
                'Куртки',
                'Платья',
                'Сумки'
            ],
            'Спорт' => [
                'Велосипеды',
                'Тренажеры',
                'Мячи',
                'Гантели',
                'Скакалки',
                'Коврики'
            ]
        ];

        foreach ($categories as $categoryName => $productNames) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => \Illuminate\Support\Str::slug($categoryName)
            ]);

            foreach ($productNames as $productName) {
                Product::create([
                    'name' => $productName,
                    'category_id' => $category->id,
                    'slug' => \Illuminate\Support\Str::slug($productName),
                    'price' => rand(1000, 50000),
                    'description' => 'Это описание для товара ' . $productName . '. Товар высокого качества по доступной цене.',
                    'image' => null
                ]);
            }
        }
    }
}
