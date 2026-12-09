<?php

/**
 * File: routes/tracking.php
 * Fungsi: Rute pelacakan produksi V-Belt
 * Deskripsi: Mendefinisikan rute tracking ritme produksi harian dan perbandingan komparasi antarperiode.
 */

use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
    Route::get('/tracking/data', [TrackingController::class, 'apiData'])->name('tracking.data');
    Route::post('/tracking/production', [TrackingController::class, 'storeProduction'])->name('tracking.production.store');
    Route::get('/tracking/reject-details', [TrackingController::class, 'rejectDetails'])->name('tracking.reject-details');
    Route::get('/tracking/lot-details', [TrackingController::class, 'lotDetails'])->name('tracking.lot-details');
    Route::get('/tracking/export-pdf', [TrackingController::class, 'exportPdf'])->name('tracking.pdf');
    Route::get('/tracking/export-excel', [TrackingController::class, 'exportExcel'])->name('tracking.excel');
    Route::get('/tracking/export-csv', [TrackingController::class, 'exportCsv'])->name('tracking.csv');
});
