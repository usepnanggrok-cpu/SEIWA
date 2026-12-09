<?php

/**
 * File: routes/warehouse.php
 * Fungsi: Rute pengelolaan gudang dan scrap
 * Deskripsi: Mendefinisikan endpoint inventaris produk lulus inspeksi dan daftar stok dibuang.
 */

use App\Http\Controllers\DiscardedStockController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Data Gudang (Warehouse / Inventory)
    Route::get('/warehouse', [WarehouseController::class, 'index'])->name('warehouse.index');
    Route::get('/warehouse/create', [WarehouseController::class, 'create'])->name('warehouse.create');
    Route::post('/warehouse', [WarehouseController::class, 'store'])->name('warehouse.store');
    Route::get('/warehouse/export', [WarehouseController::class, 'exportCsv'])->name('warehouse.export');
    Route::get('/warehouse/export-csv', [WarehouseController::class, 'exportCsv'])->name('warehouse.export-csv');
    Route::get('/warehouse/export-pdf', [WarehouseController::class, 'exportPdf'])->name('warehouse.pdf');
    Route::get('/warehouse/{id}', [WarehouseController::class, 'show'])->name('warehouse.show');
    Route::get('/warehouse/{id}/edit', [WarehouseController::class, 'edit'])->name('warehouse.edit');
    Route::put('/warehouse/{id}', [WarehouseController::class, 'update'])->name('warehouse.update');
    Route::delete('/warehouse/{id}', [WarehouseController::class, 'destroy'])->name('warehouse.destroy');

    // Stok Dibuang (Discarded Stocks)
    Route::get('/discarded-stocks', [DiscardedStockController::class, 'index'])->name('discarded-stocks.index');
    Route::get('/discarded-stocks/export/pdf', [DiscardedStockController::class, 'exportPdf'])->name('discarded-stocks.pdf');
    Route::get('/discarded-stocks/export/excel', [DiscardedStockController::class, 'exportExcel'])->name('discarded-stocks.excel');
    Route::get('/discarded-stocks/export/csv', [DiscardedStockController::class, 'exportCsv'])->name('discarded-stocks.csv');
    Route::get('/discarded-stocks/{id}', [DiscardedStockController::class, 'show'])->name('discarded-stocks.show');
});
