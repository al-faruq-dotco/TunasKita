<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $sellerId = auth()->id();

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $salesQuery = DB::table('order_items')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('payments', 'payments.order_id', '=', 'orders.id')
            ->where('products.seller_id', $sellerId)
            ->where('payments.status', 'paid')
            ->whereIn('orders.status', ['shipped', 'completed']);

        if ($startDate) {
            $salesQuery->whereDate('orders.created_at', '>=', $startDate);
        }

        if ($endDate) {
            $salesQuery->whereDate('orders.created_at', '<=', $endDate);
        }

        $summary = [
            'total_revenue' => (clone $salesQuery)
                ->sum('order_items.subtotal'),

            'total_units' => (clone $salesQuery)
                ->sum('order_items.quantity'),

            'total_transactions' => (clone $salesQuery)
                ->distinct('orders.id')
                ->count('orders.id'),
        ];

        $productSales = (clone $salesQuery)
            ->select(
                'products.id',
                'products.name'
            )
            ->selectRaw('SUM(order_items.quantity) as total_sold')
            ->selectRaw('SUM(order_items.subtotal) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_revenue')
            ->get();

        return view('seller.reports.index', compact(
            'summary',
            'productSales',
            'startDate',
            'endDate'
        ));
    }
}
