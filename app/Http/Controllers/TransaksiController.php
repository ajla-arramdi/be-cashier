<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $transaksi = Transaksi::with(['user', 'details.produk'])->latest()->paginate(10);
        
        return response()->json($transaksi);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'bayar' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();
            
            $total = 0;
            $items = $request->input('items');
            
            // Calculate total and check stock
            foreach ($items as $item) {
                $produk = Produk::findOrFail($item['produk_id']);
                
                if ($produk->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'items' => ["Stok tidak mencukupi untuk produk {$produk->nama}"]
                    ]);
                }
                
                $subtotal = $produk->harga * $item['jumlah'];
                $total += $subtotal;
            }
            
            // Check if payment is sufficient
            if ($request->bayar < $total) {
                throw ValidationException::withMessages([
                    'bayar' => ['Jumlah pembayaran tidak mencukupi']
                ]);
            }
            
            // Create transaction
            $transaksi = Transaksi::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'bayar' => $request->bayar,
                'kembalian' => $request->bayar - $total,
            ]);
            
            // Create transaction details and update stock
            foreach ($items as $item) {
                $produk = Produk::findOrFail($item['produk_id']);
                $subtotal = $produk->harga * $item['jumlah'];
                
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $item['produk_id'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $subtotal,
                ]);
                
                // Reduce product stock
                $produk->decrement('stok', $item['jumlah']);
            }
            
            DB::commit();
            
            // Load relationships for response
            $transaksi->load(['user', 'details.produk']);
            
            return response()->json([
                'message' => 'Transaksi berhasil dibuat',
                'data' => $transaksi
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'message' => 'Terjadi kesalahan saat membuat transaksi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $transaksi = Transaksi::with(['user', 'details.produk'])->findOrFail($id);
        
        return response()->json($transaksi);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();
        
        return response()->json([
            'message' => 'Transaksi berhasil dihapus'
        ]);
    }

    /**
     * Get transaction report
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function report(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Transaksi::with(['user']);
        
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
            'transactions' => $transactions
        ];
        
        return response()->json($report);
    }
}