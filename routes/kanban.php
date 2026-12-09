<?php

/**
 * File: routes/kanban.php
 * Fungsi: Rute visualisasi papan Kanban
 * Deskripsi: Mendefinisikan rute antarmuka papan Kanban dan endpoint pemindahan kartu antarkolom.
 */

use App\Http\Controllers\KanbanController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/kanban', [KanbanController::class, 'index'])->name('kanban.index');
    Route::post('/kanban/update-status', [KanbanController::class, 'updateStatus'])->name('kanban.update-status');
    Route::get('/kanban/export-pdf', [KanbanController::class, 'exportPdf'])->name('kanban.pdf');
    Route::get('/kanban/{id}/export-pdf', [KanbanController::class, 'exportItemPdf'])->name('kanban.item-pdf');
});
