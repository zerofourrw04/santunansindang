<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnakYatimController;
use App\Http\Controllers\PanitiaController;
use App\Http\Controllers\ScanLogController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('anak-yatim', AnakYatimController::class);

    Route::resource('panitia', PanitiaController::class)
        ->parameters(['panitia' => 'panitia']);

    Route::resource('donatur', DonaturController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // ← route AJAX tambah donatur dari modal pemasukan
    Route::post('donatur/ajax', [DonaturController::class, 'storeAjax'])->name('donatur.ajax');

    Route::resource('pemasukan', PemasukanController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('pengeluaran', PengeluaranController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('scan-log', ScanLogController::class);

    // QR Code
    Route::get('qrcode',           [QrCodeController::class, 'index'])->name('qrcode.index');
    Route::get('qrcode/pdf',       [QrCodeController::class, 'exportPdf'])->name('qrcode.pdf');
    Route::get('qrcode/print/all', [QrCodeController::class, 'printAll'])->name('qrcode.print');
    Route::get('qrcode/{id}',      [QrCodeController::class, 'show'])->name('qrcode.show');

    // Laporan
    Route::get('laporan',       [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/pdf',   [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';