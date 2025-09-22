<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Tai nghe', 'slug' => 'tai-nghe', 'description' => 'Tai nghe'],
            ['name' => 'Điện thoại', 'slug' => 'dien-thoai', 'description' => 'Điện thoại'],
            ['name' => 'Máy tính bảng', 'slug' => 'may-tinh-bang', 'description' => 'Máy tính bảng'],
            ['name' => 'Máy ảnh', 'slug' => 'may-anh', 'description' => 'Máy ảnh'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
