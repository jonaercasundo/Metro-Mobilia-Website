<?php

namespace Database\Seeders;

use App\Http\Controllers\ProductController as PublicProductController;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ((new PublicProductController)->products() as $index => $item) {
            $product = Product::firstOrCreate(
                ['code' => $item['code']],
                [
                    'number' => $item['number'] ?? null,
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'category' => $item['category'] ?? null,
                    'icon' => $item['icon'] ?? null,
                    'image' => $item['image'] ?? null,
                    'description' => $item['description'] ?? null,
                    'long_description' => $item['long_description'] ?? null,
                    'sort_order' => $index,
                    'is_published' => true,
                ],
            );

            if (! $product->wasRecentlyCreated) {
                continue;
            }

            foreach ($item['brands'] ?? [] as $imageIndex => $brand) {
                $product->images()->create([
                    'name' => $brand['name'],
                    'logo_path' => $brand['logo'] ?? null,
                    'image_path' => $brand['image'] ?? null,
                    'sort_order' => $imageIndex,
                ]);
            }
        }
    }
}
