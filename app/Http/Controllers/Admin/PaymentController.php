<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Order;

class PaymentController extends Controller
{
    /** Allowed payment status changes. Failed and refunded are final. */
    public const TRANSITIONS = [
        'pending'  => ['paid', 'failed'],
        'paid'     => ['refunded'],
        'failed'   => [],
        'refunded' => [],
    ];

    public function index(Request $request)
    {
        $payments = Payment::query()
            ->with(['order:id,user_id,order_code,status', 'order.user:id,name'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('method'), fn ($q) => $q->where('payment_method', $request->method))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->q . '%';
                $q->whereHas('order', fn ($o) => $o
                    ->where('order_code', 'like', $term)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)));
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'methods'  => Payment::query()->distinct()->orderBy('payment_method')->pluck('payment_method'),
        ]);
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.user', 'order.shipment']);

        return view('admin.payments.show', [
            'payment' => $payment,
            'allowed' => self::TRANSITIONS[$payment->status] ?? [],
        ]);
    }

    public function updateStatus(Request $request, Payment $payment)
{
    $data = $request->validate([
        'status' => ['required', Rule::in(['paid', 'failed', 'refunded'])],
    ]);

    $error = null;

    DB::transaction(function () use ($payment, $data, &$error) {

        $payment = Payment::lockForUpdate()->findOrFail($payment->id);

        $order = Order::whereKey($payment->order_id)
            ->lockForUpdate()
            ->firstOrFail();

        $new = $data['status'];

        // Periksa transisi status pembayaran.
        if (!in_array($new, self::TRANSITIONS[$payment->status] ?? [], true)) {
            $error = 'Status pembayaran tidak bisa diubah dari '
                . $payment->status . ' ke ' . $new . '.';
            return;
        }

        // Pembayaran tidak boleh lunas jika pesanan dibatalkan.
        if ($new === 'paid' && $order->status === 'cancelled') {
            $error = 'Pesanan ini sudah dibatalkan, pembayaran tidak bisa ditandai lunas.';
            return;
        }

        // Pembayaran gagal tidak boleh ditetapkan setelah pesanan diproses.
        if ($new === 'failed' && !in_array($order->status, ['pending', 'confirmed'], true)) {
            $error = 'Pesanan sudah diproses sehingga pembayaran tidak bisa ditandai gagal.';
            return;
        }
        // Refund hanya boleh dilakukan untuk pesanan yang sudah dibatalkan.
if ($new === 'refunded' && $order->status !== 'cancelled') {
    $error = 'Refund hanya dapat dilakukan setelah pesanan dibatalkan.';
    return;
}

        // Perbarui status pembayaran.
        $payment->update([
            'status' => $new,
            'paid_at' => $new === 'paid' ? now() : $payment->paid_at,
        ]);

        // Jika pembayaran berhasil.
        if ($new === 'paid' && $order->status === 'pending') {
            $order->update([
                'status' => 'confirmed',
            ]);
        }

       // Jika pembayaran gagal.
if ($new === 'failed' && in_array($order->status, ['pending', 'confirmed'], true)) {

    // Kembalikan stok setiap produk.
    foreach ($order->items as $item) {
        $item->product()
            ->lockForUpdate()
            ->first()?->increment('stock', $item->quantity);
    }

    // Batalkan pesanan.
    $order->update([
        'status' => 'cancelled',
    ]);

    // Batalkan pengiriman jika tersedia.
    $order->shipment?->update([
        'status' => 'cancelled',
    ]);
}
    });

    if ($error) {
        return back()->with('error', $error);
    }

    return back()->with('success', 'Status pembayaran diperbarui.');
}
}