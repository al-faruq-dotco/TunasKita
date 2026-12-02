<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\DeliveryZone;
use Illuminate\Database\Seeder;

class PaymentAndZoneSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Rekening Pembayaran
        $banks = [
            [
                'bank_name'      => 'Bank BRI',
                'account_number' => '1092-01-014829-53-4',
                'account_holder' => 'Kebun TunasKita',
                'is_active'      => true,
            ],
            [
                'bank_name'      => 'Bank BSI',
                'account_number' => '7194820563',
                'account_holder' => 'Kebun TunasKita Pekanbaru',
                'is_active'      => true,
            ],
            [
                'bank_name'      => 'DANA',
                'account_number' => '0852-7821-1898',
                'account_holder' => 'Admin TunasKita',
                'is_active'      => true,
            ],
        ];

        foreach ($banks as $bank) {
            BankAccount::updateOrCreate(
                ['bank_name' => $bank['bank_name'], 'account_number' => $bank['account_number']],
                $bank
            );
        }

        // 2. Data Zona Pengiriman
        $zones = [
            ['province' => 'Riau',           'city' => 'Kota Pekanbaru',   'shipping_cost' => 15000, 'is_active' => true],
            ['province' => 'Riau',           'city' => 'Kabupaten Kampar', 'shipping_cost' => 20000, 'is_active' => true],
            ['province' => 'Riau',           'city' => 'Kabupaten Siak',   'shipping_cost' => 25000, 'is_active' => true],
            ['province' => 'Riau',           'city' => 'Kota Dumai',       'shipping_cost' => 35000, 'is_active' => true],
            ['province' => 'Sumatera Barat', 'city' => 'Kota Padang',      'shipping_cost' => 45000, 'is_active' => true],
        ];

        foreach ($zones as $zone) {
            DeliveryZone::updateOrCreate(
                ['province' => $zone['province'], 'city' => $zone['city']],
                $zone
            );
        }
    }
}
