<?php

namespace App\Providers;

use App\Models\DiscardedStock;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            if (Auth::check() && Schema::hasTable('notifications')) {
                $user = Auth::user();

                // Auto-generate notifications if table is empty
                if (Notification::count() === 0) {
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
                })->latest()->take(5)->get();

                $view->with('sidebarRejectCount', Schema::hasTable('discarded_stocks') ? DiscardedStock::sum('quantity') : 0);
                $view->with('unreadNotificationsCount', $unreadNotificationsCount);
                $view->with('recentNotifications', $recentNotifications);
            }
        });
    }
}
