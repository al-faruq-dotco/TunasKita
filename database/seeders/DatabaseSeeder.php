<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SellerSeeder::class,
            CategorySeeder::class,
            PaymentAndZoneSeeder::class,
            CareGuideSeeder::class,
            ProductSeeder::class,
            ProductImageSeeder::class,
            ProductCareGuideSeeder::class,
        ]);
    }
}