<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Product routes
    Route::apiResource('produk', ProdukController::class);
    
    // Transaction routes
    Route::apiResource('transaksi', TransaksiController::class);
    
    // Report routes (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/report/transaction', [TransaksiController::class, 'report']);
        Route::get('/report/sales', [ReportController::class, 'sales']);
        Route::get('/report/best-selling', [ReportController::class, 'bestSellingProducts']);
        Route::get('/report/low-stock', [ReportController::class, 'lowStockProducts']);
    });
});

