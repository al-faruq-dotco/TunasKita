<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_care_guides', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->unique()
                ->constrained('products')
                ->cascadeOnDelete();

            $table->text('planting_guide')->nullable();
            $table->text('growing_media')->nullable();
            $table->text('watering_guide')->nullable();
            $table->text('sunlight_guide')->nullable();
            $table->text('fertilizing_guide')->nullable();
            $table->text('pruning_guide')->nullable();
            $table->text('pest_control_guide')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_care_guides');
    }
};