<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            [
                'slug' => 'anggur-jupiter',
                'image_path' => 'products/8zhg9LzTT3VnUuTBwdSzOZC1leB2dU1qLirEm2mz.jpg',
            ],
            [
                'slug' => 'anggur-bali',
                'image_path' => 'products/XP2MTEzMgSW2kv8nyTQwJUAz8wojbOQsMseb8tS5.jpg',
            ],
        ];

        foreach ($images as $image) {
            $product = Product::where('slug', $image['slug'])
                ->firstOrFail();

            $product->images()->updateOrCreate(
                ['image_path' => $image['image_path']],
                ['is_primary' => true]
            );
        }
    }
}