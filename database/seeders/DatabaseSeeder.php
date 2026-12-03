<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\FurnitureItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $catSofa = Category::create(['name' => 'Sofa & Ghế', 'slug' => 'sofa-ghe']);
        $catBan = Category::create(['name' => 'Bàn làm việc & Bàn ăn', 'slug' => 'ban']);
        $catGiuong = Category::create(['name' => 'Giường & Tủ', 'slug' => 'giuong-tu']);

        FurnitureItem::create([
            'category_id' => $catSofa->id,
            'name' => 'Sofa Đơn',
            'width' => 80,
            'length' => 80,
            'price' => 2500000,
            'description' => 'Sofa đơn bọc nỉ hiện đại',
            'image_2d' => 'sofa_single'
        ]);

        FurnitureItem::create([
            'category_id' => $catSofa->id,
            'name' => 'Sofa Dài 3 Chỗ',
            'width' => 200,
            'length' => 90,
            'price' => 7500000,
            'description' => 'Sofa băng dài phòng khách',
            'image_2d' => 'sofa_long'
        ]);

        FurnitureItem::create([
            'category_id' => $catBan->id,
            'name' => 'Bàn Làm Việc',
            'width' => 120,
            'length' => 60,
            'price' => 1800000,
            'description' => 'Bàn gỗ chân sắt 1m2',
            'image_2d' => 'desk'
        ]);

        FurnitureItem::create([
            'category_id' => $catGiuong->id,
            'name' => 'Giường Ngủ Đôi (1m8)',
            'width' => 180,
            'length' => 200,
            'price' => 9500000,
            'description' => 'Giường ngủ MDF chống ẩm',
            'image_2d' => 'bed'
        ]);
    }
}