<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnakYatimController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\PanitiaController;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;

// ── Anak Yatim ──────────────────────────────────────────────
Route::apiResource('anak-yatim', AnakYatimController::class);
Route::get('anak-yatim/token/{token}', [AnakYatimController::class, 'findByToken']);

// ── Scan QR Code ─────────────────────────────────────────────
Route::post('scan',        [ScanController::class, 'scan'])->name('scan');
Route::get('scan/today',   [ScanController::class, 'today']);
Route::get('scan/history', [ScanController::class, 'history']);

// ── Panitia ──────────────────────────────────────────────────
Route::apiResource('panitia', PanitiaController::class)
    ->parameters(['panitia' => 'panitia']);

// ── Donatur ──────────────────────────────────────────────────
Route::apiResource('donatur', DonaturController::class);

// ── Pemasukan ─────────────────────────────────────────────────
Route::apiResource('pemasukan', PemasukanController::class);
Route::get('ringkasan-keuangan', [PemasukanController::class, 'ringkasan']);

// ── Pengeluaran ───────────────────────────────────────────────
Route::apiResource('pengeluaran', PengeluaranController::class);