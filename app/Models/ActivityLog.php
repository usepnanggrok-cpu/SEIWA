<?php

/**
 * File: app/Models/ActivityLog.php
 * Fungsi: Model log audit aktivitas
 * Deskripsi: Mencatat setiap tindakan pengguna (login, CRUD, ekspor) ke database untuk kebutuhan pelacakan riwayat audit.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'old_value',
        'new_value',
        'subject_type',
        'subject_id',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log an activity quickly with optional old/new values
     */
    public static function log(
        string $action,
        string $description,
        ?string $subjectType = null,
        ?int $subjectId = null,
        $oldValue = null,
        $newValue = null
    ): void {
        $oldStr = is_array($oldValue) || is_object($oldValue) ? json_encode($oldValue) : ($oldValue !== null ? (string) $oldValue : null);
        $newStr = is_array($newValue) || is_object($newValue) ? json_encode($newValue) : ($newValue !== null ? (string) $newValue : null);

        static::create([
            'user_id' => auth()->id() ?? 1,
            'action' => $action,
            'description' => $description,
            'old_value' => $oldStr,
            'new_value' => $newStr,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'created_at' => now(),
        ]);
    }
}
