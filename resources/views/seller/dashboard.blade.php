@extends('seller.layouts.app')
@section('title','Ringkasan Penjual')
@section('heading','Ringkasan Toko')
@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-semibold uppercase tracking-[.18em] text-[#6c8b70]">Seller workspace</p><h1 class="mt-2 text-3xl font-extrabold green">Halo, {{ auth()->user()->name }} 👋</h1><p class="mt-2 muted">Pantau produk, pesanan, dan aktivitas toko Anda dari satu tempat.</p></div><a href="{{ route('seller.products.create') }}" class="btn">＋ Tambah Produk</a></div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">@foreach($stats as $stat)<div class="card p-5"><div class="flex items-center justify-between"><span class="text-sm font-semibold muted">{{ $stat['label'] }}</span><span class="grid h-11 w-11 place-items-center rounded-2xl bg-green-50 text-xl">{{ $stat['icon'] }}</span></div><p class="mt-4 text-3xl font-extrabold green">{{ number_format($stat['value'],0,',','.') }}</p><p class="mt-1 text-xs muted">{{ $stat['hint'] }}</p></div>
@endforeach</div>
{{-- Notifikasi Stok Menipis --}}
@if($lowStockProducts->isNotEmpty())
    <section class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <div class="mb-4 flex items-center gap-3">
            <span class="text-2xl">⚠️</span>
            <div>
                <h2 class="font-bold text-amber-800">
                    Peringatan Stok Menipis
                </h2>
                <p class="text-sm text-amber-700">
                    Ada {{ $lowStockProducts->count() }} produk yang stoknya perlu segera ditambah.
                </p>
            </div>
        </div>

        <div class="space-y-3">
            @foreach($lowStockProducts as $product)
                <div class="flex items-center justify-between gap-3 rounded-xl bg-white p-4">
                    <div>
                        <p class="font-semibold text-gray-800">
                            {{ $product->name }}
                        </p>
                        <p class="text-sm text-gray-500">
                            Stok tersisa: {{ $product->stock }} unit
                        </p>
                    </div>

                    @if($product->stock == 0)
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                            Stok Habis
                        </span>
                    @else
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                            Stok Menipis
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endif
<div class="mt-7 grid gap-5 xl:grid-cols-[1.5fr_1fr]"><section class="card overflow-hidden"><div class="flex items-center justify-between border-b border-green-50 px-5 py-4"><div><h2 class="font-bold green">Pesanan Terbaru</h2><p class="text-xs muted">Pesanan yang berisi produk toko Anda</p></div><a href="{{ route('seller.orders.index') }}" class="text-sm font-semibold green">Lihat semua →</a></div><div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-green-50/70 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Pesanan</th><th class="px-5 py-3">Pelanggan</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr></thead><tbody>@forelse($recentOrders as $order)<tr class="border-t border-green-50"><td class="px-5 py-4 font-semibold">{{ $order->order_code }}<p class="text-xs muted">{{ $order->created_at?->format('d M Y') }}</p></td><td class="px-5 py-4">{{ $order->user->name ?? '-' }}</td><td class="px-5 py-4"><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">{{ ucfirst($order->status) }}</span></td><td class="px-5 py-4 text-right"><a class="font-semibold green" href="{{ route('seller.orders.show',$order) }}">Detail</a></td></tr>@empty<tr><td colspan="4" class="px-5 py-10 text-center muted">Belum ada pesanan untuk produk Anda.</td></tr>@endforelse</tbody></table></div></section>
<section class="card p-5"><div class="mb-4"><h2 class="font-bold green">Produk Terlaris</h2><p class="text-xs muted">Berdasarkan unit pesanan terkirim/selesai</p></div><div class="space-y-4">@forelse($topProducts as $product)<div class="flex items-center justify-between gap-3"><div class="min-w-0"><p class="truncate text-sm font-semibold">{{ $product->name }}</p><p class="text-xs muted">Stok {{ $product->stock }}</p></div><span class="rounded-xl bg-green-50 px-3 py-2 text-sm font-bold green">{{ $product->sold }} terjual</span></div>@empty<p class="py-8 text-center text-sm muted">Belum ada data penjualan.</p>@endforelse</div></section></div>
@endsection
