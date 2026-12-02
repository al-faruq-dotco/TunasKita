<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCareGuide;
use Illuminate\Database\Seeder;

class ProductCareGuideSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::where('slug', 'anggur-bali')->first();

        if (!$product) {
            $this->command->warn('Produk Anggur Bali belum tersedia. Seeder dilewati.');

            return;
        }

        ProductCareGuide::updateOrCreate(
            ['product_id' => $product->id],
            [
                'planting_guide' => 'Tanam bibit anggur pada lubang sedalam 30–40 cm. Pastikan akar tidak terlipat.',
                'growing_media' => 'Gunakan campuran tanah, kompos, dan sekam bakar dengan drainase baik.',
                'watering_guide' => 'Siram 1–2 kali sehari sesuai kondisi kelembapan tanah.',
                'sunlight_guide' => 'Letakkan tanaman di tempat yang mendapatkan sinar matahari langsung minimal 6 jam sehari.',
                'fertilizing_guide' => 'Berikan pupuk organik secara berkala sesuai kebutuhan tanaman.',
                'pruning_guide' => 'Pangkas cabang kering dan tunas yang tidak produktif.',
                'pest_control_guide' => 'Periksa daun secara rutin dan segera pisahkan bagian tanaman yang terserang hama.',
            ]
        );
    }
}