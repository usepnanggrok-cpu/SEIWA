<?php

/**
 * File: routes/inspections.php
 * Fungsi: Rute modul transaksi inspeksi QC
 * Deskripsi: Mendefinisikan rute alur CRUD inspeksi, upload foto bukti defect, dan verifikasi status.
 */

use App\Http\Controllers\InspectionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Inspections CRUD
    Route::get('/inspections', [InspectionController::class, 'index'])->name('inspections.index');
    Route::get('/inspections/create', [InspectionController::class, 'create'])->name('inspections.create');
    Route::post('/inspections', [InspectionController::class, 'store'])->name('inspections.store');
    Route::get('/inspections/{id}', [InspectionController::class, 'show'])->name('inspections.show');
    Route::get('/inspections/{id}/edit', [InspectionController::class, 'edit'])->name('inspections.edit');
    Route::put('/inspections/{id}', [InspectionController::class, 'update'])->name('inspections.update');
    Route::patch('/inspections/{id}/qc', [InspectionController::class, 'update'])->name('inspections.update-qc');
    Route::delete('/inspections/{id}', [InspectionController::class, 'destroy'])->name('inspections.destroy');

    // Verification, Photos & Print Label
    Route::post('/inspections/{id}/verify', [InspectionController::class, 'verify'])->name('inspections.verify');
    Route::post('/inspections/{id}/photos', [InspectionController::class, 'uploadPhoto'])->name('inspections.upload-photo');
    Route::delete('/inspections/{id}/photos/{photoId}', [InspectionController::class, 'destroyPhoto'])->name('inspections.destroy-photo');
    Route::get('/inspections/{id}/label', [InspectionController::class, 'printLabel'])->name('inspections.label');
});
