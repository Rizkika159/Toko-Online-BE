<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\PesananController;
use App\Http\Controllers\Api\StatistikController;
use App\Http\Middleware\CekTokenCustom;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware([CekTokenCustom::class])->group(function () {
    
    Route::apiResource('produk', ProdukController::class);
    Route::apiResource('pelanggan', PelangganController::class);
    Route::apiResource('pesanan', PesananController::class);
    
    Route::get('/statistik', [StatistikController::class, 'index']);
    
});