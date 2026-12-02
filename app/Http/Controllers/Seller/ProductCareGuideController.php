<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductCareGuideController extends Controller
{
    public function edit(int $product)
    {
        $product = Product::where('seller_id', auth()->id())
            ->with('careGuide')
            ->findOrFail($product);

        return view('seller.products.care-guide', compact('product'));
    }

    public function update(Request $request, int $product)
    {
        $product = Product::where('seller_id', auth()->id())
            ->findOrFail($product);

        $data = $request->validate([
            'planting_guide' => ['nullable', 'string'],
            'growing_media' => ['nullable', 'string'],
            'watering_guide' => ['nullable', 'string'],
            'sunlight_guide' => ['nullable', 'string'],
            'fertilizing_guide' => ['nullable', 'string'],
            'pruning_guide' => ['nullable', 'string'],
            'pest_control_guide' => ['nullable', 'string'],
        ]);

        $product->careGuide()->updateOrCreate(
            ['product_id' => $product->id],
            $data
        );

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Panduan perawatan produk berhasil disimpan.');
    }
}