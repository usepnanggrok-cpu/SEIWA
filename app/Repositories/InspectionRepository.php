<?php

/**
 * File: app/Repositories/InspectionRepository.php
 * Fungsi: Repository query inspeksi QC
 * Deskripsi: Mengenkapsulasi query database kompleks terkait data inspeksi, pagination, dan filtering kartu Kanban.
 */

namespace App\Repositories;

use App\Models\Inspection;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class InspectionRepository
{
    /**
     * Build base query scoped by user role
     */
    public function queryForUser(User $user): Builder
    {
        $query = Inspection::query();

        if (! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('inspector_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        return $query;
    }

    /**
     * Get inspections for Kanban board ordered by priority and id
     */
    public function getForKanban(User $user, array $filters = []): Collection
    {
        $query = $this->queryForUser($user)->with(['inspector', 'creator']);

        if (! empty($filters['line'])) {
            $query->where('production_line', $filters['line']);
        }

        if (! empty($filters['inspector_id'])) {
            $query->where('inspector_id', $filters['inspector_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('inspection_code', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('lot_number', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%")
                    ->orWhere('customer', 'like', "%{$search}%");
            });
        }

        return $query->orderByRaw("FIELD(priority, 'Kritis', 'Tinggi', 'Sedang', 'Rendah')")
            ->orderBy('id', 'desc')
            ->get();
    }
}
