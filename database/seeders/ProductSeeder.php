<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('email', 'seller@tunaskita.test')
            ->firstOrFail();

        $products = [
            [
                'name' => 'Anggur Jupiter',
                'slug' => 'anggur-jupiter',
                'description' => 'Bibit anggur Jupiter dengan harga Rp120.000.',
                'price' => 120000,
                'stock' => 4,
                'category' => 'Anggur Tanpa Biji (Seedless)',
                'availability' => 'available',
                'status' => 'active',
            ],
            [
                'name' => 'Anggur Bali',
                'slug' => 'anggur-bali',
                'description' => null,
                'price' => 100000,
                'stock' => 480,
                'category' => 'Anggur Warna Favorit',
                'availability' => 'available',
                'status' => 'active',
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('name', $item['category'])
                ->firstOrFail();

            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'seller_id' => $seller->id,
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'availability' => $item['availability'],
                    'status' => $item['status'],
                ]
            );
        }
    }
}