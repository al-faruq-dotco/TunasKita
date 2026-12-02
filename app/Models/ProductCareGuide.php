<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCareGuide extends Model
{
    protected $fillable = [
        'product_id',
        'planting_guide',
        'growing_media',
        'watering_guide',
        'sunlight_guide',
        'fertilizing_guide',
        'pruning_guide',
        'pest_control_guide',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}