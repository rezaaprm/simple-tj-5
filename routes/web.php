<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransportasiController;


Route::get('/welcome', function () {
    return view('welcome');
});

// Route untuk halaman utama (versi 1 - tampilan lama)
Route::get('/', [TransportasiController::class, 'indeksPeta']);

// Route untuk halaman versi 2 (tampilan baru dengan accordion)
Route::get('/peta-v2', [TransportasiController::class, 'indeksPetaV2']);

// Optional: Route untuk halaman versi 1 dengan URL berbeda
Route::get('/peta-v1', [TransportasiController::class, 'indeksPeta']);

// Route JSON sederhana
Route::get('/test-json', function () {
    return response()->json(['message' => 'OK']);
});

Route::get('/routes-json', [TransportasiController::class, 'getRoutesJson']);
Route::get('/api/json/halte', [TransportasiController::class, 'getJsonHalte']);
Route::get('/api/json/shape', [TransportasiController::class, 'getJsonShape']);
Route::get('/api/json/rute', [TransportasiController::class, 'getJsonRute']);
Route::get('/api/json/warna', [TransportasiController::class, 'getJsonWarna']);
