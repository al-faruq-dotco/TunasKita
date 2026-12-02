<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-semibold">Nama produk *</label>
        <input name="name" value="{{ old('name', $product->name ?? '') }}" required class="field">
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Kategori *</label>
        <select name="category_id" required class="field">
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Harga (Rp) *</label>
        <input type="number" min="0" step="1000" name="price" value="{{ old('price', $product->price ?? 0) }}" required class="field">
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Stok *</label>
        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required class="field">
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Umur tanaman</label>
        <input name="plant_age" value="{{ old('plant_age', $product->plant_age ?? '') }}" placeholder="Contoh: 3 bulan" class="field">
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Ukuran tanaman</label>
        <input name="plant_size" value="{{ old('plant_size', $product->plant_size ?? '') }}" placeholder="Contoh: 40-50 cm" class="field">
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Ketersediaan</label>
        <select name="availability" class="field">
            @foreach(['available' => 'Tersedia', 'out_of_stock' => 'Habis', 'preorder' => 'Pre-order'] as $key => $label)
                <option value="{{ $key }}" @selected(old('availability', $product->availability ?? 'available') === $key)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="mb-1 block text-sm font-semibold">Status produk</label>
        <select name="status" class="field">
            <option value="active" @selected(old('status', $product->status ?? 'active') === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status', $product->status ?? 'active') === 'inactive')>Nonaktif</option>
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-semibold">Deskripsi</label>
        <textarea name="description" rows="4" class="field">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-semibold">Foto produk (maksimal 5 foto, 2 MB/foto)</label>
        <input type="file" name="images[]" multiple accept="image/png,image/jpeg,image/webp" class="field">
    </div>
</div>
