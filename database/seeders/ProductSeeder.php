<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // دسته‌بندی غذا
        $foodCategory = Category::create([
            'title' => 'غذاهای اصلی',
            'type' => 'food',
        ]);

        foreach (range(1, 12) as $j) {
            Product::create([
                'category_id' => $foodCategory->id,
                'title' => 'غذای شماره ' . $j,
                'description' => 'توضیحات غذای شماره ' . $j,
                'content' => 'محتوای کامل غذا',
                'price' => rand(10000, 90000),
                'discount_price' => rand(5000, 8000),
                'rate' => rand(10, 50) / 10,
                'total_likes' => rand(0, 100),
                'total_good_likes' => rand(0, 50),
                'total_bad_likes' => rand(0, 50),
                'image_url' => '/assets/img/dish' . rand(1, 2) . '.png',
            ]);
        }

        // دسته‌بندی غذا
        $foodCategory = Category::create([
            'title' => 'پیتزاها',
            'type' => 'food',
        ]);

        foreach (range(1, 12) as $j) {
            Product::create([
                'category_id' => $foodCategory->id,
                'title' => 'غذای شماره ' . $j,
                'description' => 'توضیحات غذای شماره ' . $j,
                'content' => 'محتوای کامل غذا',
                'price' => rand(10000, 90000),
                'discount_price' => rand(5000, 8000),
                'rate' => rand(10, 50) / 10,
                'total_likes' => rand(0, 100),
                'total_good_likes' => rand(0, 50),
                'total_bad_likes' => rand(0, 50),
                'image_url' => '/assets/img/dish' . rand(1, 2) . '.png',
            ]);
        }

        // دسته‌بندی غذا
        $foodCategory = Category::create([
            'title' => 'پاستا',
            'type' => 'food',
        ]);

        foreach (range(1, 12) as $j) {
            Product::create([
                'category_id' => $foodCategory->id,
                'title' => 'غذای شماره ' . $j,
                'description' => 'توضیحات غذای شماره ' . $j,
                'content' => 'محتوای کامل غذا',
                'price' => rand(10000, 90000),
                'discount_price' => rand(5000, 8000),
                'rate' => rand(10, 50) / 10,
                'total_likes' => rand(0, 100),
                'total_good_likes' => rand(0, 50),
                'total_bad_likes' => rand(0, 50),
                'image_url' => '/assets/img/dish' . rand(1, 2) . '.png',
            ]);
        }

        // دسته‌بندی نوشیدنی‌ها
        $drinkCategory = Category::create([
            'title' => 'نوشیدنی‌های خنک',
            'type' => 'drink',
        ]);

        foreach (range(1, 6) as $j) {
            Product::create([
                'category_id' => $drinkCategory->id,
                'title' => 'نوشیدنی ' . $j,
                'description' => 'توضیحات نوشیدنی ' . $j,
                'content' => 'محتوای کامل نوشیدنی',
                'price' => rand(5000, 20000),
                'discount_price' => null,
                'rate' => rand(10, 50) / 10,
                'total_likes' => rand(0, 100),
                'total_good_likes' => rand(0, 50),
                'total_bad_likes' => rand(0, 50),
                'image_url' => '/assets/img/drink' . rand(1, 5) . '.png',
            ]);
        }
        // دسته‌بندی نوشیدنی‌ها
        $drinkCategory = Category::create([
            'title' => 'نوشیدنی‌های سبک',
            'type' => 'drink',
        ]);

        foreach (range(1, 6) as $j) {
            Product::create([
                'category_id' => $drinkCategory->id,
                'title' => 'نوشیدنی ' . $j,
                'description' => 'توضیحات نوشیدنی ' . $j,
                'content' => 'محتوای کامل نوشیدنی',
                'price' => rand(5000, 20000),
                'discount_price' => null,
                'rate' => rand(10, 50) / 10,
                'total_likes' => rand(0, 100),
                'total_good_likes' => rand(0, 50),
                'total_bad_likes' => rand(0, 50),
                'image_url' => '/assets/img/drink' . rand(1, 5) . '.png',
            ]);
        }

        // دسته‌بندی نوشیدنی‌ها
        $drinkCategory = Category::create([
            'title' => 'نوشیدنی‌های گرم',
            'type' => 'drink',
        ]);

        foreach (range(1, 6) as $j) {
            Product::create([
                'category_id' => $drinkCategory->id,
                'title' => 'نوشیدنی ' . $j,
                'description' => 'توضیحات نوشیدنی ' . $j,
                'content' => 'محتوای کامل نوشیدنی',
                'price' => rand(5000, 20000),
                'discount_price' => null,
                'rate' => rand(10, 50) / 10,
                'total_likes' => rand(0, 100),
                'total_good_likes' => rand(0, 50),
                'total_bad_likes' => rand(0, 50),
                'image_url' => '/assets/img/drink' . rand(1, 5) . '.png',
            ]);
        }
    }
}
