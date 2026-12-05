@extends('customer.layouts.app')

@section('title', $product->name)

@section('content')
    <div class="space-y-10">

        <div class="grid gap-8 md:grid-cols-2">

            {{-- GALERI GAMBAR PRODUK --}}
            <div class="overflow-hidden rounded-3xl border border-green-100 bg-white">
                @php
                    $gallery = $product->images->sortByDesc('is_primary')->values();
                @endphp

                <img
                    id="main-image"
                    class="h-96 w-full bg-green-50 object-cover"
                    src="{{ $product->thumbnail_url }}"
                    alt="{{ $product->name }}"
                >

                @if ($gallery->count() > 1)
                    <div class="flex gap-2 overflow-x-auto p-3">
                        @foreach ($gallery as $img)
                            <button
                                type="button"
                                data-src="{{ $img->url }}"
                                onclick="document.getElementById('main-image').src = this.dataset.src"
                                class="shrink-0"
                            >
                                <img
                                    class="h-16 w-16 rounded-lg border border-green-100 object-cover"
                                    src="{{ $img->url }}"
                                    alt="Foto {{ $loop->iteration }} {{ $product->name }}"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- INFORMASI PRODUK --}}
            <div>
                <p class="text-sm text-[#718071]">
                    {{ $product->category?->name }}
                </p>

                <h1 class="mt-2 text-3xl font-extrabold text-[#244d35]">
                    {{ $product->name }}
                </h1>

                <p class="mt-4 text-2xl font-bold text-[#244d35]">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <p class="mt-4">
                    {{ $product->description }}
                </p>

                {{-- DETAIL PRODUK --}}
                <div class="my-5 text-sm leading-7 text-[#718071]">
                    Usia tanaman: {{ $product->plant_age ?? '-' }}<br>
                    Ukuran: {{ $product->plant_size ?? '-' }}<br>
                    Stok: {{ $product->stock }}<br>

                    Ketersediaan:
                    {{ $product->availability === 'preorder'
                        ? 'Preorder'
                        : ($product->isAvailableForPurchase() ? 'Tersedia' : 'Tidak tersedia') }}
                </div>

                {{-- KERANJANG DAN WISHLIST --}}
                @if ($product->isAvailableForPurchase())
                    <form
                        method="POST"
                        action="{{ route('customer.cart.store', $product) }}"
                        class="flex gap-3"
                    >
                        @csrf

                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            max="{{ $product->stock }}"
                            value="1"
                            class="w-24 rounded-xl border border-green-100 p-3"
                        >

                        <button class="rounded-full bg-[#315d40] px-5 py-3 font-semibold text-white">
                            Tambah ke Keranjang
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('customer.wishlist.store', $product) }}"
                        class="mt-3"
                    >
                        @csrf

                        <button class="rounded-full border border-green-700 px-5 py-2 text-[#244d35]">
                            ♡ Simpan Favorit
                        </button>
                    </form>
                @else
                    <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-900">
                        Produk ini sedang tidak tersedia untuk dibeli.
                    </p>
                @endif
                {{-- KONSULTASI DENGAN SELLER --}}
@php
    $sellerPhone = preg_replace('/\D+/', '', $product->seller?->phone ?? '');

    if (str_starts_with($sellerPhone, '0')) {
        $sellerPhone = '62' . substr($sellerPhone, 1);
    } elseif (str_starts_with($sellerPhone, '8')) {
        $sellerPhone = '62' . $sellerPhone;
    }

    $message = "Halo, saya ingin bertanya mengenai produk {$product->name} di TunasKita. Apakah saya bisa mendapatkan informasi lebih lanjut?";
@endphp

<div class="mt-5">
    @if ($sellerPhone)
        <a
            href="https://wa.me/{{ $sellerPhone }}?text={{ urlencode($message) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-green-600 px-5 py-3 font-semibold text-white transition hover:bg-green-700"
        >
            <span>💬</span>
            Konsultasi via WhatsApp
        </a>
    @else
        <p class="rounded-xl bg-amber-50 p-3 text-sm text-amber-800">
            Nomor WhatsApp Seller belum tersedia.
        </p>
    @endif
</div>
            </div>
        </div>

        {{-- PANDUAN PERAWATAN PRODUK --}}
        @if ($product->careGuide)
            @php
                $careFields = [
                    'planting_guide' => 'Cara Penanaman',
                    'growing_media' => 'Media Tanam',
                    'watering_guide' => 'Panduan Penyiraman',
                    'sunlight_guide' => 'Kebutuhan Sinar Matahari',
                    'fertilizing_guide' => 'Panduan Pemupukan',
                    'pruning_guide' => 'Panduan Pemangkasan',
                    'pest_control_guide' => 'Pengendalian Hama dan Penyakit',
                ];
            @endphp

            @php
                $hasCareContent = collect($careFields)->keys()->contains(
                    fn ($field) => filled($product->careGuide->$field)
                );
            @endphp

            @if ($hasCareContent)
                <section class="rounded-3xl border border-green-100 bg-white p-6 md:p-8">

                    <div class="mb-6">
                        <span class="text-sm font-semibold text-green-700">
                            🌱 INFORMASI TAMBAHAN
                        </span>

                        <h2 class="mt-2 text-2xl font-extrabold text-[#244d35]">
                            Panduan Perawatan Bibit
                        </h2>

                        <p class="mt-2 text-sm text-[#718071]">
                            Pelajari cara merawat {{ $product->name }}
                            agar dapat tumbuh dengan baik.
                        </p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        @foreach ($careFields as $field => $label)
                            @if (filled($product->careGuide->$field))
                                <div class="rounded-2xl border border-green-100 bg-[#f7f9f4] p-5">
                                    <h3 class="mb-3 font-bold text-[#244d35]">
                                        {{ $label }}
                                    </h3>

                                    <p class="whitespace-pre-line text-sm leading-7 text-slate-600">{{ $product->careGuide->$field }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>

                </section>
            @endif
        @endif

    </div>
@endsection