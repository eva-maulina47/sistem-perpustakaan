<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AnggotaController;
use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\PeminjamanController;

Route::get('/test', fn() => response()->json(['message' => 'API is working!']));

Route::apiResource('admin', AdminController::class);
Route::apiResource('anggota', AnggotaController::class);
Route::apiResource('buku', BukuController::class);
Route::apiResource('peminjaman', PeminjamanController::class);
