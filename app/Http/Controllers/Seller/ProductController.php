<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private const MAX_IMAGES = 5;

    public function index(Request $request)
    {
        $products = Product::with(['category', 'primaryImage'])
            ->where('seller_id', auth()->id())
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        return view('seller.products.create', [
            'product' => null,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->normalizeStockAvailability($request->validate($this->rules()));
        $storedPaths = [];

        try {
            DB::transaction(function () use ($data, $request, &$storedPaths) {
                $product = Product::create(collect($data)->except('images')->all() + [
                    'seller_id' => auth()->id(),
                    'slug' => $this->uniqueSlug($data['name']),
                ]);
                $storedPaths = $this->saveImages($product, $request);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($storedPaths);
            throw $e;
        }

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = $this->ownedProduct($id)->load('images');

        return view('seller.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $product = $this->ownedProduct($id);
        $data = $this->normalizeStockAvailability($request->validate($this->rules()));

        $existingCount = $product->images()->count();
        $incomingCount = count($request->file('images', []));

        if (($existingCount + $incomingCount) > self::MAX_IMAGES) {
            $remaining = max(0, self::MAX_IMAGES - $existingCount);
            throw ValidationException::withMessages([
                'images' => "Maksimal 5 gambar per produk. Saat ini sudah ada {$existingCount} gambar (sisa slot: {$remaining}).",
            ]);
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use ($data, $request, $product, &$storedPaths) {
                $product->update(collect($data)->except('images')->all());
                $storedPaths = $this->saveImages($product, $request);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($storedPaths);
            throw $e;
        }

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $product = $this->ownedProduct($id);
        if (OrderItem::where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk sudah pernah dipesan. Nonaktifkan produk agar riwayat transaksi tetap aman.');
        }

        $paths = $product->images()->pluck('image_path')->all();
        $product->delete();
        Storage::disk('public')->delete($paths);

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function destroyImage(int $image)
    {
        $record = ProductImage::whereHas('product', fn ($q) => $q->where('seller_id', auth()->id()))->findOrFail($image);
        $productId = $record->product_id;
        $wasPrimary = $record->is_primary;

        Storage::disk('public')->delete($record->image_path);
        $record->delete();

        if ($wasPrimary) {
            ProductImage::where('product_id', $productId)->orderBy('id')->first()?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Gambar produk dihapus.');
    }

    public function setPrimary(int $image)
    {
        $record = ProductImage::whereHas('product', fn ($q) => $q->where('seller_id', auth()->id()))->findOrFail($image);
        ProductImage::where('product_id', $record->product_id)->update(['is_primary' => false]);
        $record->update(['is_primary' => true]);

        return back()->with('success', 'Gambar utama diperbarui.');
    }

    private function ownedProduct(int $id): Product
    {
        return Product::where('seller_id', auth()->id())->findOrFail($id);
    }

    private function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stock' => ['required', 'integer', 'min:0'],
            'plant_age' => ['nullable', 'string', 'max:80'],
            'plant_size' => ['nullable', 'string', 'max:80'],
            'availability' => ['required', Rule::in(['available', 'out_of_stock', 'preorder'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'images' => ['nullable', 'array', 'max:'.self::MAX_IMAGES],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function normalizeStockAvailability(array $data): array
    {
        if ((int) $data['stock'] === 0 && $data['availability'] === 'available') {
            $data['availability'] = 'out_of_stock';
        }

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::limit(Str::slug($name), 170, '') ?: 'produk';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function saveImages(Product $product, Request $request): array
    {
        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $storedPaths = [];

        foreach ($request->file('images', []) as $file) {
            $path = $file->store('products', 'public');
            $storedPaths[] = $path;

            $product->images()->create([
                'image_path' => $path,
                'is_primary' => ! $hasPrimary,
            ]);
            $hasPrimary = true;
        }

        return $storedPaths;
    }
}