@extends('seller.layouts.app')

@section('title', 'Edit Produk')
@section('heading', 'Edit Produk')

@section('content')
    <div class="mb-5">
        <a href="{{ route('seller.products.index') }}" class="text-sm font-semibold green">← Kembali ke produk</a>
        <h1 class="mt-3 text-2xl font-extrabold green">Perbarui Produk</h1>
        <p class="mt-1 text-sm muted">Perbarui detail produk dan stok toko Anda.</p>
    </div>

    {{-- Form utama hanya untuk memperbarui data produk. --}}
    <form method="POST"
          action="{{ route('seller.products.update', $product) }}"
          enctype="multipart/form-data"
          class="card p-5 md:p-7">
        @csrf
        @method('PUT')

        @include('seller.products._form')

        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn">Simpan Produk</button>
            <a href="{{ route('seller.products.index') }}" class="rounded-xl border border-green-100 px-4 py-2.5 text-sm font-semibold">Batal</a>
        </div>
    </form>

    {{-- Form hapus/jadikan foto utama harus berada di luar form utama (tidak boleh nested form). --}}
    @if($product->images->isNotEmpty())
        <section class="card mt-5 p-5 md:p-7">
            <p class="mb-3 text-sm font-semibold">Foto tersimpan</p>

            <div class="flex flex-wrap gap-3">
                @foreach($product->images as $image)
                    <div class="w-28">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="Foto {{ $product->name }}"
                             class="h-24 w-28 rounded-xl object-cover">

                        <div class="mt-1 flex justify-between gap-2 text-xs">
                            @if($image->is_primary)
                                <span class="text-green-700">Utama</span>
                            @else
                                <form method="POST" action="{{ route('seller.products.images.primary', $image) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-blue-700">Jadikan utama</button>
                                </form>
                            @endif

                            <form method="POST"
                                  action="{{ route('seller.products.images.destroy', $image) }}"
                                  onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
