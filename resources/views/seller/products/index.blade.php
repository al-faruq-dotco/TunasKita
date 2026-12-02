@extends('seller.layouts.app')

@section('title', 'Produk Saya')
@section('heading', 'Manajemen Produk')

@section('content')

<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold green">Produk Saya</h1>
        <p class="mt-1 text-sm muted">Kelola katalog bibit anggur yang Anda jual.</p>
    </div>

    <a href="{{ route('seller.products.create') }}" class="btn">
        ＋ Tambah Produk
    </a>
</div>

<form class="card mb-5 flex flex-wrap gap-3 p-4">
    <input
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari nama produk..."
        class="field min-w-[220px] flex-1"
    >

    <select name="status" class="field w-auto">
        <option value="">Semua status</option>
        <option value="active" @selected(request('status')==='active')>Aktif</option>
        <option value="inactive" @selected(request('status')==='inactive')>Nonaktif</option>
    </select>

    <button class="btn">Filter</button>

    <a href="{{ route('seller.products.index') }}"
       class="rounded-xl border border-green-100 px-4 py-2.5 text-sm font-semibold">
        Reset
    </a>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-green-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Produk</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Harga</th>
                    <th class="px-5 py-3">Stok</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr class="border-t border-green-50">

                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->primaryImage)
                                    <img
                                        src="{{ asset('storage/'.$product->primaryImage->image_path) }}"
                                        class="h-12 w-12 rounded-xl object-cover"
                                    >
                                @else
                                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-green-50 text-xl">
                                        🌱
                                    </div>
                                @endif

                                <div>
                                    <p class="font-semibold">{{ $product->name }}</p>
                                    <p class="text-xs muted">{{ $product->slug }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="px-5 py-4">
                            {{ $product->category->name ?? '-' }}
                        </td>

                        <td class="px-5 py-4 font-semibold">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $product->stock }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex flex-wrap justify-end gap-3">

                                <a
                                    class="font-semibold text-blue-600 hover:text-blue-800"
                                    href="{{ route('seller.products.care-guide.edit', $product->id) }}"
                                >
                                    Panduan
                                </a>

                                <a
                                    class="font-semibold green"
                                    href="{{ route('seller.products.edit', $product) }}"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('seller.products.destroy', $product) }}"
                                    onsubmit="return confirm('Hapus produk ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button class="font-semibold text-red-600">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center muted">
                            Belum ada produk. Tambahkan produk pertama toko Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-green-50 p-4">
        {{ $products->links() }}
    </div>
</div>

@endsection