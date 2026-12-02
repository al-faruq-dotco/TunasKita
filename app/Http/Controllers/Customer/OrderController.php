<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product', 'payment', 'shipment')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items.product', 'payment', 'shipment.tracking');

        return view('customer.orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $cancelled = DB::transaction(function () use ($order) {
            $locked = Order::with(['items', 'shipment', 'payment'])
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($locked->status !== 'pending') {
                return false;
            }

            // Kembalikan stok setiap produk di pesanan.
            foreach ($locked->items as $item) {
                $item->product()->lockForUpdate()->first()?->increment('stock', $item->quantity);
            }

            $locked->update(['status' => 'cancelled']);
            $locked->shipment?->update(['status' => 'cancelled']);

           $paymentStatus = match ($locked->payment->status) {
    'pending' => 'failed',
    default   => $locked->payment->status,
};

            return true;
        });

        if (! $cancelled) {
            return back()->with('error', 'Hanya pesanan berstatus menunggu yang dapat dibatalkan.');
        }

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function uploadPaymentProof(Request $request, Order $order): RedirectResponse
{
    abort_unless($order->user_id === auth()->id(), 403);

    // Ambil data pembayaran terbaru.
    $order->load('payment');

    // Pastikan pesanan masih menunggu pembayaran.
    if ($order->status !== 'pending') {
        return back()->with('error', 'Bukti pembayaran tidak dapat diunggah karena pesanan sudah diproses atau dibatalkan.');
    }

    // Pastikan metode pembayaran adalah transfer manual.
    if ($order->payment?->payment_method !== 'transfer_manual') {
        return back()->with('error', 'Upload bukti pembayaran hanya tersedia untuk transfer manual.');
    }

    // Bukti hanya dapat diunggah selama pembayaran masih pending.
    if ($order->payment?->status !== 'pending') {
        return back()->with('error', 'Status pembayaran sudah berubah. Bukti pembayaran tidak dapat diunggah kembali.');
    }

    $request->validate([
        'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $path = $request->file('proof_image')->store('payment-proofs', 'public');

    $order->payment->update([
        'proof_image' => 'storage/' . $path,
    ]);

    return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi Admin.');
}
}
