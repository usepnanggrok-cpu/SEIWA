<?php

/**
 * File: routes/web.php
 * Fungsi: Rute utama aplikasi web
 * Deskripsi: Mendaftarkan middleware global, menghubungkan grup rute modular, dan routing dashboard.
 */

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard (if authenticated) or login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Language Quick Switcher
Route::get('/locale/{lang}', [SettingsController::class, 'switchLocale'])->name('locale.switch');

// Authentication Routes (Guest & Logout)
require __DIR__.'/auth.php';

// Authenticated Core Application Routes
Route::middleware('auth')->group(function () {

    // Dashboard (dynamic based on role: Admin / User)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');

    // Profile & Settings
    Route::get('/profile', [SettingsController::class, 'index'])->name('profile.index');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.update-profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');
    Route::put('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.update-preferences');
    Route::put('/settings/system', [SettingsController::class, 'updateSystem'])->name('settings.update-system');

    // Notifications Center
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Modularized Domain Routes
    require __DIR__.'/kanban.php';
    require __DIR__.'/inspections.php';
    require __DIR__.'/warehouse.php';
    require __DIR__.'/tracking.php';
    require __DIR__.'/admin.php';
});
