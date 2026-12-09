<?php

/**
 * File: app/Models/Notification.php
 * Fungsi: Model notifikasi sistem
 * Deskripsi: Menyimpan pemberitahuan internal untuk pengguna terkait update tugas inspeksi, verifikasi, atau status sistem.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'link',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kirim notifikasi belum dibaca (is_read = false) ke seluruh Admin aktif serta Inspector/Pembuat terkait
     * saat terjadi pembaruan verifikasi atau perubahan status Lulus/Ditolak.
     */
    public static function notifyInspectionStatus(
        Inspection $inspection,
        string $title,
        string $message,
        string $type = 'verified'
    ): void {
        $adminIds = User::where('role', 'admin')
            ->where('status', 'active')
            ->pluck('id')
            ->toArray();

        $recipientIds = collect(array_merge(
            $adminIds,
            [$inspection->inspector_id, $inspection->created_by, Auth::id()]
        ))
            ->filter()
            ->unique()
            ->values();

        $link = route('inspections.show', $inspection->id);

        if ($recipientIds->isEmpty()) {
            static::create([
                'user_id' => null,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'link' => $link,
                'is_read' => false,
            ]);

            return;
        }

        foreach ($recipientIds as $userId) {
            static::create([
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'link' => $link,
                'is_read' => false,
            ]);
        }
    }
}
