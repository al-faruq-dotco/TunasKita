@extends('seller.layouts.app')

@section('title', 'Panduan Perawatan Produk')
@section('heading', 'Panduan Perawatan Produk')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Panduan Perawatan Produk
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Lengkapi panduan perawatan untuk produk:
            <strong>{{ $product->name }}</strong>
        </p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('seller.products.care-guide.update', $product->id) }}"
          method="POST"
          class="space-y-5 rounded-xl border bg-white p-6 shadow-sm">

        @csrf
        @method('PUT')

        @php
            $fields = [
                'planting_guide' => 'Cara Penanaman',
                'growing_media' => 'Media Tanam',
                'watering_guide' => 'Panduan Penyiraman',
                'sunlight_guide' => 'Kebutuhan Sinar Matahari',
                'fertilizing_guide' => 'Panduan Pemupukan',
                'pruning_guide' => 'Panduan Pemangkasan',
                'pest_control_guide' => 'Pengendalian Hama dan Penyakit',
            ];
        @endphp

        @foreach ($fields as $field => $label)
            <div>
                <label for="{{ $field }}"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    {{ $label }}
                </label>

                <textarea
                    id="{{ $field }}"
                    name="{{ $field }}"
                    rows="4"
                    class="w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500"
                    placeholder="Tuliskan {{ strtolower($label) }} untuk produk ini..."
                >{{ old($field, $product->careGuide?->{$field}) }}</textarea>
            </div>
        @endforeach

        <div class="flex flex-wrap justify-end gap-3 border-t pt-5">
            <a href="{{ route('seller.products.index') }}"
               class="rounded-lg border px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                Kembali
            </a>

            <button type="submit"
                    class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                Simpan Panduan
            </button>
        </div>

    </form>
</div>
@endsection