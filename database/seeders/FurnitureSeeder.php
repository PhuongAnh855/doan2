<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\FurnitureItem;

class FurnitureSeeder extends Seeder
{
    public function run()
    {
        FurnitureItem::query()->delete();
        Category::query()->delete();

        $data = [
            'Nội Thất Phòng Khách' => [
                ['name' => 'Sofa Đơn Cao Cấp', 'width' => 80, 'length' => 80, 'price' => 2500000],
                ['name' => 'Sofa Dài 3 Chỗ Nỉ', 'width' => 210, 'length' => 90, 'price' => 7500000],
                ['name' => 'Bàn Trà Gỗ Tròn', 'width' => 70, 'length' => 70, 'price' => 1800000],
                ['name' => 'Kệ TV Hiện Đại', 'width' => 180, 'length' => 45, 'price' => 3200000],
                ['name' => 'Đèn Cây Trang Trí', 'width' => 40, 'length' => 40, 'price' => 950000],
            ],
            'Nội Thất Phòng Bếp' => [
                ['name' => 'Bàn Ăn 4 Ghế Gỗ', 'width' => 140, 'length' => 80, 'price' => 4800000],
                ['name' => 'Tủ Bếp Chữ L', 'width' => 240, 'length' => 60, 'price' => 12500000],
                ['name' => 'Tủ Lạnh 2 Cánh', 'width' => 80, 'length' => 75, 'price' => 15000000],
                ['name' => 'Bếp Từ & Hút Mùi', 'width' => 75, 'length' => 50, 'price' => 6200000],
                ['name' => 'Bồn Rửa Bếp Đôi', 'width' => 80, 'length' => 48, 'price' => 2100000],
            ],
            'Nội Thất Phòng Ngủ' => [
                ['name' => 'Giường Ngủ Đôi (1m8)', 'width' => 180, 'length' => 200, 'price' => 9500000],
                ['name' => 'Giường Ngủ Đơn (1m2)', 'width' => 120, 'length' => 200, 'price' => 5800000],
                ['name' => 'Tủ Quần Áo 4 Cánh', 'width' => 180, 'length' => 60, 'price' => 8200000],
                ['name' => 'Bàn Trang Điểm', 'width' => 100, 'length' => 50, 'price' => 2700000],
                ['name' => 'Kệ Đầu Giường', 'width' => 45, 'length' => 40, 'price' => 850000],
            ],
            'Nội Thất Phòng Tắm' => [
                ['name' => 'Bồn Tắm Nằm', 'width' => 150, 'length' => 75, 'price' => 8900000],
                ['name' => 'Bồn Cầu Khối', 'width' => 40, 'length' => 70, 'price' => 3100000],
                ['name' => 'Bộ Lavabo & Tủ Dưới', 'width' => 80, 'length' => 50, 'price' => 4200000],
                ['name' => 'Gương Tắm Đèn LED', 'width' => 70, 'length' => 70, 'price' => 1300000],
            ]
        ];

        foreach ($data as $catName => $items) {
            $category = Category::create(['name' => $catName]);
            foreach ($items as $item) {
                $category->furnitureItems()->create($item);
            }
        }
    }
}
