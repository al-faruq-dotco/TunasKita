<?php

namespace Database\Seeders;

use App\Models\CareGuide;
use App\Models\GuideCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class CareGuideSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat kategori panduan
        $categories = [
            [
                'name' => 'Pemangkasan',
                'description' => 'Panduan pemangkasan batang dan daun tanaman anggur.',
            ],
            [
                'name' => 'Pemupukan',
                'description' => 'Panduan pemberian pupuk sesuai kebutuhan tanaman anggur.',
            ],
            [
                'name' => 'Pengendalian Hama',
                'description' => 'Panduan mengenali dan mengatasi hama tanaman anggur.',
            ],
            [
                'name' => 'Penyiraman',
                'description' => 'Panduan penyiraman tanaman anggur yang tepat.',
            ],
        ];

        foreach ($categories as $category) {
            GuideCategory::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }

        // Mengambil akun admin
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@tunaskita.com'],
                [
                    'name' => 'Admin Kebun TunasKita',
                    'password' => bcrypt('12345678'),
                    'role' => 'admin',
                ]
            );
        }

        // Membuat panduan contoh
        $category = GuideCategory::where('name', 'Penyiraman')->first();

        CareGuide::firstOrCreate(
            ['title' => 'Cara Merawat Bibit Anggur Setelah Ditanam'],
            [
                'guide_category_id' => $category->id,
                'user_id' => $admin->id,
                'content' => "Setelah bibit anggur ditanam, diperlukan perawatan yang tepat agar tanaman tumbuh sehat.\n\n1. Penyiraman\nSiram tanaman secara rutin sesuai kondisi kelembapan media tanam. Hindari penyiraman berlebihan.\n\n2. Pencahayaan\nTempatkan tanaman di area yang mendapatkan sinar matahari cukup.\n\n3. Pemupukan\nBerikan pupuk sesuai kebutuhan dan usia tanaman.\n\n4. Pemangkasan\nPotong bagian tanaman yang kering atau tidak sehat.\n\n5. Pengendalian Hama\nPeriksa daun dan batang secara berkala.",
                'image' => null,
            ]
        );
    }
}