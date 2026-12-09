<?php

/**
 * File: database/migrations/2026_09_21_000001_update_inspections_and_logs_table.php
 * Fungsi: Migrasi database: Memperbarui struktur tabel inspections and logs table
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_09_21_000001_update_inspections_and_logs_table.php).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            $table->text('reject_reason')->nullable()->after('defect');
            $table->string('reject_action')->default('DIBUANG')->nullable()->after('reject_reason');
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])->default('pending')->after('reject_action');
            $table->foreignId('verified_by')->nullable()->after('verification_status')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');

            $table->index('verification_status');
            $table->index('deadline');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->text('old_value')->nullable()->after('description');
            $table->text('new_value')->nullable()->after('old_value');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropIndex(['verification_status']);
            $table->dropIndex(['deadline']);
            $table->dropColumn([
                'reject_reason',
                'reject_action',
                'verification_status',
                'verified_by',
                'verified_at',
            ]);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn(['old_value', 'new_value']);
        });
    }
};
