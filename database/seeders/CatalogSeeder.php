<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $shirts = Category::firstOrCreate(['slug' => 'ao'], ['name' => 'Áo']);
        $fashion = Category::firstOrCreate(['slug' => 'thoi-trang'], ['name' => 'Thời trang']);
        $basic = Brand::firstOrCreate(['slug' => 'eshopper-basic'], ['name' => 'E-Shopper Basic']);
        $studio = Brand::firstOrCreate(['slug' => 'eshopper-studio'], ['name' => 'E-Shopper Studio']);

        $samples = [
            ['Áo polo đen', 56], ['Áo thun trắng', 32], ['Áo sơ mi', 49],
            ['Áo thun họa tiết', 39], ['Áo kiểu nữ', 45], ['Áo polo cổ bẻ', 52],
            ['Áo khoác nhẹ', 68], ['Áo thun dáng rộng', 38], ['Áo sơ mi tay ngắn', 49],
            ['Áo nữ cổ tròn', 45], ['Váy dạo phố', 79], ['Áo kiểu công sở', 59],
            ['Áo phối màu', 42], ['Áo mặc hằng ngày', 37], ['Áo thun dáng suông', 41],
        ];

        foreach ($samples as $index => [$name, $price]) {
            $number = $index + 1;
            $folder = $number <= 6 ? 'home' : 'shop';
            $image = $number <= 12
                ? "frontend/images/{$folder}/product{$number}.jpg"
                : 'frontend/images/home/recommend'.($number - 12).'.jpg';
            $categoryId = $number <= 6 ? $shirts->id : $fashion->id;
            $brandId = $number <= 6 ? $basic->id : $studio->id;

            $product = Product::firstOrCreate(['image' => $image], [
                'name' => $name,
                'slug' => 'mau-eshopper-'.$number,
                'price' => $price,
                'category_id' => $categoryId,
                'brand_id' => $brandId,
                'description' => '<p>Mẫu thời trang trong bộ sưu tập E-Shopper.</p>',
                'stock' => 20,
            ]);

            if ($product->wasRecentlyCreated === false && $product->category_id === null && $product->brand_id === null) {
                $product->update(['category_id' => $categoryId, 'brand_id' => $brandId, 'stock' => 20]);
            }
        }

        DB::table('news')->insertOrIgnore([
            'title' => 'Bộ sưu tập mới tại E-Shopper',
            'slug' => 'bo-suu-tap-moi-tai-e-shopper',
            'description' => 'Khám phá các mẫu thời trang mới.',
            'content' => 'Bộ sưu tập mới gồm áo polo, áo thun và áo sơ mi cho trang phục hằng ngày.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
