@extends('admin.layouts.app')
@section('title', 'Kelola Rekening Pembayaran')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-[#24472f]">Rekening Pembayaran</h1>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form Tambah Rekening --}}
        <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-[#24472f]">Tambah Rekening Baru</h2>
            <form method="POST" action="{{ route('admin.bank-accounts.store') }}" class="grid gap-4 md:grid-cols-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-semibold">Nama Bank / E-Wallet</label>
                    <input type="text" name="bank_name" placeholder="Contoh: Bank BRI / DANA" required
                        class="w-full rounded-xl border border-[#dce6dc] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Nomor Rekening / HP</label>
                    <input type="text" name="account_number" placeholder="Contoh: 1234-01-009876-53-2" required
                        class="w-full rounded-xl border border-[#dce6dc] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Atas Nama</label>
                    <input type="text" name="account_holder" placeholder="Contoh: Kebun TunasKita" required
                        class="w-full rounded-xl border border-[#dce6dc] px-3 py-2 text-sm">
                </div>
                <div class="flex items-end gap-3">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300">
                        Aktif
                    </label>
                    <button type="submit" class="rounded-full bg-[#315b3c] px-5 py-2 text-sm font-semibold text-white">
                        + Simpan
                    </button>
                </div>
            </form>
        </div>

        {{-- Daftar Rekening (Edit & Hapus) --}}
        <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm overflow-x-auto">
            <h2 class="mb-4 text-lg font-bold text-[#24472f]">Daftar Rekening Tersimpan</h2>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-green-100 text-[#68776a]">
                        <th class="py-3">Bank / E-Wallet</th>
                        <th class="py-3">Nomor Rekening</th>
                        <th class="py-3">Atas Nama</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-green-50">
                    @forelse ($bankAccounts as $bank)
                        <tr>
                            <form method="POST" action="{{ route('admin.bank-accounts.update', $bank) }}">
                                @csrf
                                @method('PUT')
                                <td class="py-3 pr-2">
                                    <input type="text" name="bank_name" value="{{ $bank->bank_name }}" required
                                        class="w-full rounded-lg border border-[#dce6dc] px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-3 pr-2">
                                    <input type="text" name="account_number" value="{{ $bank->account_number }}" required
                                        class="w-full rounded-lg border border-[#dce6dc] px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-3 pr-2">
                                    <input type="text" name="account_holder" value="{{ $bank->account_holder }}" required
                                        class="w-full rounded-lg border border-[#dce6dc] px-2.5 py-1.5 text-sm">
                                </td>
                                <td class="py-3 pr-2">
                                    <label class="inline-flex items-center gap-1.5 text-xs">
                                        <input type="checkbox" name="is_active" value="1" @checked($bank->is_active)>
                                        {{ $bank->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </label>
                                </td>
                                <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                    <button type="submit"
                                        class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white">
                                        Update
                                    </button>
                            </form>
                            <form method="POST" action="{{ route('admin.bank-accounts.destroy', $bank) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus rekening ini?')"
                                    class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">
                                    Hapus
                                </button>
                            </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-[#68776a]">Belum ada rekening pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
