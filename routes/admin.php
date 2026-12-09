<?php

/**
 * File: routes/admin.php
 * Fungsi: Rute manajemen administrator
 * Deskripsi: Mendefinisikan endpoint untuk pengelolaan user, master data, log aktivitas, dan pengaturan sistem.
 */

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->group(function () {
    // Reports (PDF, Excel, CSV)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'generatePdf'])->name('reports.pdf');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    Route::get('/reports/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
    Route::get('/laporan', fn () => redirect()->route('reports.index'));
    Route::get('/laporan/pdf', fn () => redirect()->route('reports.pdf', request()->query()));

    // Master Data Management
    Route::get('/master-data', [MasterDataController::class, 'index'])->name('master.index');
    Route::post('/master-data/parts', [MasterDataController::class, 'storePart'])->name('master.parts.store');
    Route::put('/master-data/parts/{id}', [MasterDataController::class, 'updatePart'])->name('master.parts.update');
    Route::delete('/master-data/parts/{id}', [MasterDataController::class, 'destroyPart'])->name('master.parts.destroy');

    Route::post('/master-data/lines', [MasterDataController::class, 'storeLine'])->name('master.lines.store');
    Route::put('/master-data/lines/{id}', [MasterDataController::class, 'updateLine'])->name('master.lines.update');
    Route::delete('/master-data/lines/{id}', [MasterDataController::class, 'destroyLine'])->name('master.lines.destroy');

    Route::post('/master-data/defects', [MasterDataController::class, 'storeDefect'])->name('master.defects.store');
    Route::put('/master-data/defects/{id}', [MasterDataController::class, 'updateDefect'])->name('master.defects.update');
    Route::delete('/master-data/defects/{id}', [MasterDataController::class, 'destroyDefect'])->name('master.defects.destroy');

    Route::post('/master-data/locations', [MasterDataController::class, 'storeLocation'])->name('master.locations.store');
    Route::put('/master-data/locations/{id}', [MasterDataController::class, 'updateLocation'])->name('master.locations.update');
    Route::delete('/master-data/locations/{id}', [MasterDataController::class, 'destroyLocation'])->name('master.locations.destroy');

    // Activity Logs (System Audit Trail)
    Route::get('/activities', [ActivityLogController::class, 'index'])->name('activities.index');

    // User Management
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/users/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    // Aliases for /pengguna
    Route::get('/pengguna', fn () => redirect()->route('users.index'));
    Route::get('/pengguna/tambah', fn () => redirect()->route('users.create'));
    Route::get('/pengguna/{user}', fn ($user) => redirect()->route('users.show', $user));
    Route::get('/pengguna/{user}/edit', fn ($user) => redirect()->route('users.edit', $user));
});
