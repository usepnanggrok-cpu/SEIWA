<?php

/**
 * File: app/Policies/InspectionPolicy.php
 * Fungsi: Policy otorisasi inspeksi QC
 * Deskripsi: Mengatur izin akses operasi inspeksi: admin memiliki akses penuh, user hanya dapat mengelola tugas miliknya.
 */

namespace App\Policies;

use App\Models\Inspection;
use App\Models\User;

class InspectionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Inspection $inspection): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $inspection->inspector_id === $user->id || $inspection->created_by === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Inspection $inspection): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $inspection->inspector_id === $user->id || $inspection->created_by === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Inspection $inspection): bool
    {
        // Admin only
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update inspection status.
     */
    public function updateStatus(User $user, Inspection $inspection): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $inspection->inspector_id === $user->id;
    }
}
