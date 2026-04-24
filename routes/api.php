<?php
// routes/api.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NavigasiApiController;
use App\Http\Controllers\TransportasiController;


Route::get('/cari-rute', [NavigasiApiController::class, 'cariRute']);
Route::get('/routes-json', [TransportasiController::class, 'getRoutesJson']);
