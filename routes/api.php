<?php

use App\Http\Controllers\Api\KunjunganController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Routes for Kunjungan (Protected with Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Get kunjungan dengan parameter lengkap
    Route::get('/kunjungan', [KunjunganController::class, 'index']);
    
    // Get kunjungan hari ini
    Route::get('/kunjungan/{tableSuffix}/hari-ini', [KunjunganController::class, 'hariIni']);
    
    // Get kunjungan per bulan
    Route::get('/kunjungan/{tableSuffix}/bulan/{tahun}/{bulan}', [KunjunganController::class, 'bulan']);
    
    // Get kunjungan per tahun
    Route::get('/kunjungan/{tableSuffix}/tahun/{tahun}', [KunjunganController::class, 'tahun']);
    
    // Get detail kunjungan dengan pagination
    Route::get('/kunjungan/{tableSuffix}/detail', [KunjunganController::class, 'detail']);
});
