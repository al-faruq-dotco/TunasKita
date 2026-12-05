@extends('seller.layouts.app')

@section('title', 'Laporan Penjualan')
@section('heading', 'Laporan Penjualan')

@section('content')

<div class="mb-7">
    <h1 class="text-2xl font-extrabold green">Laporan Penjualan 📊</h1>
    <p class="mt-2 muted">Pantau pendapatan dan performa penjualan toko Anda.</p>
</div>

{{-- Filter Tanggal --}}
<div class="card mb-6 p-5">
    <form action="{{ route('seller.reports.index') }}" method="GET"
        class="flex flex-wrap items-end gap-4">

        <div>
            <label class="mb-2 block text-sm font-semibold">Dari Tanggal</label>
            <input type="date" name="start_date"
                value="{{ $startDate }}"
                class="field">
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold">Sampai Tanggal</label>
            <input type="date" name="end_date"
                value="{{ $endDate }}"
                class="field">
        </div>

        <button type="submit" class="btn">Terapkan Filter</button>

        <a href="{{ route('seller.reports.index') }}"
            class="rounded-xl border px-5 py-3 text-sm font-semibold">
            Reset
        </a>
    </form>
</div>

{{-- Ringkasan Penjualan --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

    <div class="card p-5">
        <p class="text-sm muted">Total Pendapatan</p>
        <h2 class="mt-3 text-2xl font-extrabold green">
            Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}
        </h2>
    </div>

    <div class="card p-5">
        <p class="text-sm muted">Unit Terjual</p>
        <h2 class="mt-3 text-2xl font-extrabold green">
            {{ number_format($summary['total_units'], 0, ',', '.') }} Unit
        </h2>
    </div>

    <div class="card p-5">
        <p class="text-sm muted">Total Transaksi</p>
        <h2 class="mt-3 text-2xl font-extrabold green">
            {{ number_format($summary['total_transactions'], 0, ',', '.') }}
        </h2>
    </div>

</div>

{{-- Tabel Penjualan Produk --}}
<div class="card mt-7 overflow-hidden">

    <div class="border-b border-green-50 px-5 py-4">
        <h2 class="font-bold green">Rincian Penjualan Produk</h2>
        <p class="text-xs muted">Ringkasan penjualan setiap produk toko Anda.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">

            <thead class="bg-green-50/70 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-4">No</th>
                    <th class="px-5 py-4">Nama Produk</th>
                    <th class="px-5 py-4">Unit Terjual</th>
                    <th class="px-5 py-4">Total Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($productSales as $index => $product)
                    <tr class="border-t border-green-50">
                        <td class="px-5 py-4">{{ $index + 1 }}</td>

                        <td class="px-5 py-4 font-semibold">
                            {{ $product->name }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $product->total_sold }} Unit
                        </td>

                        <td class="px-5 py-4 font-semibold green">
                            Rp{{ number_format($product->total_revenue, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center muted">
                            Belum ada data penjualan pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
