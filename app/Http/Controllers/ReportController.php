<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Get sales report
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sales(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Transaksi::query();
        
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        $transactions = $query->get();
        
        $report = [
            'total_transactions' => $transactions->count(),
            'total_revenue' => $transactions->sum('total'),
            'total_items_sold' => $transactions->sum(function ($transaction) {
                return $transaction->details->sum('jumlah');
            }),
            'average_transaction_value' => $transactions->count() > 0 ? $transactions->avg('total') : 0,
        ];
        
        return response()->json($report);
    }

    /**
     * Get best selling products
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function bestSellingProducts(Request $request)
    {
        $request->validate([
            'limit' => 'nullable|integer|min:1|max:100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $limit = $request->limit ?? 10;
        
        $query = Produk::select('produks.*')
            ->join('detail_transaksis', 'produks.id', '=', 'detail_transaksis.produk_id')
            ->join('transaksis', 'detail_transaksis.transaksi_id', '=', 'transaksis.id')
            ->selectRaw('SUM(detail_transaksis.jumlah) as total_sold')
            ->groupBy('produks.id')
            ->orderBy('total_sold', 'desc')
            ->limit($limit);
        
        if ($request->start_date) {
            $query->whereDate('transaksis.created_at', '>=', $request->start_date);
        }
        
        if ($request->end_date) {
            $query->whereDate('transaksis.created_at', '<=', $request->end_date);
        }
        
        $products = $query->get();
        
        return response()->json($products);
    }

    /**
     * Get low stock products
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function lowStockProducts(Request $request)
    {
        $request->validate([
            'threshold' => 'nullable|integer|min:0',
        ]);

        $threshold = $request->threshold ?? 10;
        
        $products = Produk::where('stok', '<=', $threshold)
            ->orderBy('stok', 'asc')
            ->get();
        
        return response()->json($products);
    }
}