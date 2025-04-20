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
        foreach (range(1, 2) as $i) {
            $category = Category::create([
                'title' => 'دسته بندی شماره ' . $i,
            ]);

            foreach (range(1, 12) as $j) {
                Product::create([
                    'category_id' => $category->id,
                    'title' => 'محصول ' . $i . '-' . $j,
                    'description' => 'توضیحات محصول ' . $i . '-' . $j,
                    'content' => 'محتوای کامل محصول برای تست',
                    'price' => rand(10000, 90000),
                    'discount_price' => rand(5000, 8000),
                    'rate' => rand(10, 50) / 10,
                    'total_likes' => rand(0, 100),
                    'total_good_likes' => rand(0, 50),
                    'total_bad_likes' => rand(0, 50),
                    'image_url' => '/assets/img/dish' . rand(1, 2) . '.png',
                ]);
            }
        }
    }
}
