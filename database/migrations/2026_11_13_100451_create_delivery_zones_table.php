<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();

            $table->string('province', 100);
            $table->string('city', 100);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // 4. Zona Pengiriman & Opsi Ambil Sendiri (Pickup)
            $zones = [
                [
                    'province'      => 'Pickup di Kebun',
                    'city'          => 'Ambil Sendiri di Kebun (Gratis Ongkir)',
                    'shipping_cost' => 0,
                    'is_active'     => true,
                ],
                [
                    'province'      => 'Riau',
                    'city'          => 'Kota Pekanbaru',
                    'shipping_cost' => 15000,
                    'is_active'     => true,
                ],
                [
                    'province'      => 'Riau',
                    'city'          => 'Kampar / Siak / Pelalawan',
                    'shipping_cost' => 25000,
                    'is_active'     => true,
                ],
            ];

            foreach ($zones as $zone) {
                \App\Models\DeliveryZone::firstOrCreate(
                    ['province' => $zone['province'], 'city' => $zone['city']],
                    [
                        'shipping_cost' => $zone['shipping_cost'],
                        'is_active'     => $zone['is_active'],
                    ]
                );
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};
