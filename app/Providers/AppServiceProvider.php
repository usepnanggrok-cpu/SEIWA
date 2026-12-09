<?php

/**
 * File: app/Providers/AppServiceProvider.php
 * Fungsi: Provider konfigurasi layanan aplikasi
 * Deskripsi: Menginisialisasi konfigurasi framework, registrasi gate otorisasi, dan listener global.
 */

namespace App\Providers;

use App\Models\DiscardedStock;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (file_exists(__DIR__.'/../helpers.php')) {
            require_once __DIR__.'/../helpers.php';
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Blade directives for user-configured date & time formatting
        Blade::directive('appDate', function ($expression) {
            return "<?php echo format_app_date({$expression}); ?>";
        });

        Blade::directive('appDateTime', function ($expression) {
            return "<?php echo format_app_datetime({$expression}); ?>";
        });

        Blade::directive('appTime', function ($expression) {
            return "<?php echo format_app_time({$expression}); ?>";
        });

        // Register Carbon macros
        Carbon::macro('toAppDate', function () {
            return $this->format(app_date_format());
        });

        Carbon::macro('toAppDateTime', function (bool $withSeconds = false) {
            return $this->format(app_datetime_format($withSeconds));
        });

        Carbon::macro('toAppTime', function (bool $withSeconds = false) {
            return $this->format(app_time_format($withSeconds));
        });

        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();

                // Auto-generate sample notifications once when empty (indexed EXISTS check)
                if (! Notification::exists()) {
                    Notification::create([
                        'title' => 'Inspeksi Butuh Review',
                        'message' => 'Terdapat inspeksi baru yang siap untuk ditinjau.',
                        'type' => 'review',
                        'link' => route('inspections.index', ['status' => 'Review']),
                        'is_read' => false,
                        'created_at' => now()->subMinutes(15),
                    ]);
                    Notification::create([
                        'title' => 'Barang Reject Ditemukan',
                        'message' => 'Inspeksi dengan status Reject telah otomatis masuk ke Data Reject.',
                        'type' => 'reject',
                        'link' => route('discarded-stocks.index'),
                        'is_read' => false,
                        'created_at' => now()->subHours(1),
                    ]);
                    Notification::create([
                        'title' => 'Pengingat Batas Waktu',
                        'message' => 'Periksa daftar inspeksi yang mendekati batas waktu pengerjaan.',
                        'type' => 'deadline',
                        'link' => route('inspections.index'),
                        'is_read' => false,
                        'created_at' => now()->subHours(2),
                    ]);
                }

                $unreadNotificationsCount = Notification::where(function ($q) use ($user) {
                    $q->whereNull('user_id')->orWhere('user_id', $user->id);
                })->where('is_read', false)->count();

                $recentNotifications = Notification::where(function ($q) use ($user) {
                    $q->whereNull('user_id')->orWhere('user_id', $user->id);
                })->orderBy('is_read')->latest('created_at')->latest('id')->take(5)->get();

                $view->with('sidebarRejectCount', (int) DiscardedStock::sum('quantity'));
                $view->with('unreadNotificationsCount', $unreadNotificationsCount);
                $view->with('recentNotifications', $recentNotifications);
            }
        });
    }
}
