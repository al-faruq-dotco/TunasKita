<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private const TRANSITIONS = [
        'pending' => ['confirmed'],
        'confirmed' => ['processing'],
        'processing' => ['shipped'],
        'shipped' => ['completed'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function index(Request $request)
    {
        $orders = $this->sellerOrders()
            ->with([
                'user:id,name,email',
                'payment:id,order_id,status',
                'items' => fn ($q) => $q->whereHas('product', fn ($p) => $p->where('seller_id', auth()->id()))
                    ->with('product:id,name,seller_id'),
            ])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), fn ($q) => $q->where('order_code', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('seller.orders.index', compact('orders'));
    }

    public function show(int $id)
    {
        $order = $this->sellerOrders()
            ->with([
                'user',
                'payment',
                'shipment',
                'items' => fn ($q) => $q->whereHas('product', fn ($p) => $p->where('seller_id', auth()->id()))
                    ->with('product'),
            ])
            ->findOrFail($id);

        $allowed = self::TRANSITIONS[$order->status] ?? [];
        $sellerSubtotal = (float) $order->items->sum('subtotal');

        return view('seller.orders.show', compact('order', 'allowed', 'sellerSubtotal'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::TRANSITIONS))],
            'courier' => ['nullable', 'string', 'max:255'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
        ]);

        $errorMessage = null;
        $fieldError = null;

        DB::transaction(function () use ($id, $data, &$errorMessage, &$fieldError) {
            $order = $this->sellerOrders()
                ->with(['items.product', 'shipment', 'payment'])
                ->lockForUpdate()
                ->findOrFail($id);

            $foreignItems = $order->items()
                ->whereHas('product', fn ($q) => $q->where('seller_id', '!=', auth()->id()))
                ->count();

            if ($foreignItems > 0) {
                $errorMessage = 'Pesanan ini berisi produk dari lebih dari satu penjual. Perubahan status harus dilakukan oleh administrator.';

                return;
            }

            if (! in_array($data['status'], self::TRANSITIONS[$order->status] ?? [], true)) {
                $errorMessage = 'Perubahan status pesanan tidak diperbolehkan.';

                return;
            }

            $resolvedCourier = filled($data['courier'] ?? null)
                ? trim($data['courier'])
                : ($order->shipment?->courier ?? null);

            if ($data['status'] === 'shipped' && empty($resolvedCourier)) {
                $fieldError = ['courier' => 'Nama kurir wajib diisi saat pesanan dikirim.'];

                return;
            }

            $paymentMethod = strtolower(trim((string) ($order->payment?->payment_method ?? '')));
            $paymentStatus = strtolower(trim((string) ($order->payment?->status ?? '')));
            $isCOD = $paymentMethod === 'cod';
            $requiresPayment = in_array($data['status'], ['processing', 'shipped', 'completed'], true);

            if ($requiresPayment && ! $isCOD && $paymentStatus !== 'paid') {
                $errorMessage = 'Pesanan tidak dapat diproses karena pembayaran belum dikonfirmasi lunas.';

                return;
            }

            $order->update(['status' => $data['status']]);

            if ($order->shipment) {
                $shipmentData = match ($data['status']) {
                    'processing' => ['status' => 'processing'],
                    'shipped' => [
                        'status' => 'shipped',
                        'courier' => $resolvedCourier,
                        'tracking_number' => filled($data['tracking_number'] ?? null)
                            ? trim($data['tracking_number'])
                            : $order->shipment->tracking_number,
                        'shipped_at' => now(),
                    ],
                    'completed' => ['status' => 'delivered', 'delivered_at' => now()],
                    default => [],
                };

                if ($shipmentData) {
                    $order->shipment->update($shipmentData);
                    DB::table('shipment_tracking')->insert([
                        'shipment_id' => $order->shipment->id,
                        'status' => $shipmentData['status'],
                        'description' => match ($data['status']) {
                            'processing' => 'Pesanan sedang diproses penjual.',
                            'shipped' => 'Pesanan telah dikirim / siap diambil oleh penjual.',
                            'completed' => 'Pesanan telah diterima.',
                        },
                        'tracked_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            if ($data['status'] === 'completed'
                && $order->payment
                && $isCOD
                && $paymentStatus === 'pending'
            ) {
                $order->payment->update(['status' => 'paid', 'paid_at' => now()]);
            }
        });

        if ($fieldError) {
            return back()->withErrors($fieldError);
        }

        if ($errorMessage) {
            return back()->with('error', $errorMessage);
        }

        return redirect()->route('seller.orders.show', $id)->with('success', 'Status pesanan berhasil diperbarui.');
    }

    private function sellerOrders()
    {
        return Order::whereHas('items.product', fn ($q) => $q->where('seller_id', auth()->id()));
    }
}