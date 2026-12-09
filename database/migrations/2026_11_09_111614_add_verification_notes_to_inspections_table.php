<?php

/**
 * File: database/migrations/2026_11_09_111614_add_verification_notes_to_inspections_table.php
 * Fungsi: Migrasi database: Menambahkan kolom pada tabel verification notes to inspections table
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_11_09_111614_add_verification_notes_to_inspections_table.php).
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
            $table->text('verification_notes')->nullable()->after('verified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            $table->dropColumn('verification_notes');
        });
    }
};
