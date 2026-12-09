<?php

/**
 * File: app/Http/Controllers/NotificationController.php
 * Fungsi: Controller notifikasi internal
 * Deskripsi: Menampilkan dan mengelola status pesan notifikasi sistem untuk pengguna.
 */

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = $request->get('tab', 'all');

        $query = Notification::where(function ($q) use ($user) {
            $q->whereNull('user_id')->orWhere('user_id', $user->id);
        });

        if ($tab === 'unread') {
            $query->where('is_read', false);
        }

        $notifications = $query->orderBy('is_read')->latest('created_at')->latest('id')->paginate(15)->withQueryString();
        $unreadCount = Notification::where(function ($q) use ($user) {
            $q->whereNull('user_id')->orWhere('user_id', $user->id);
        })->where('is_read', false)->count();

        return view('notifications.index', compact('notifications', 'unreadCount', 'tab'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notifikasi ditandai telah dibaca.');
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        Notification::where(function ($q) use ($user) {
            $q->whereNull('user_id')->orWhere('user_id', $user->id);
        })->where('is_read', false)->update(['is_read' => true]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }
}
