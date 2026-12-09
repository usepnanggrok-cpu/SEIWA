<?php

/**
 * File: database/migrations/2026_10_08_121006_add_shift_to_production_records_and_inspections_tables.php
 * Fungsi: Migrasi database: Menambahkan kolom pada tabel shift to production records and inspections tables
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_10_08_121006_add_shift_to_production_records_and_inspections_tables.php).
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
        if (! Schema::hasColumn('production_records', 'shift')) {
            Schema::table('production_records', function (Blueprint $table) {
                $table->string('shift', 50)->default('Shift 1')->after('production_line')->index();
            });
        }

        if (! Schema::hasColumn('inspections', 'shift')) {
            Schema::table('inspections', function (Blueprint $table) {
                $table->string('shift', 50)->default('Shift 1')->after('production_line')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('production_records', 'shift')) {
            Schema::table('production_records', function (Blueprint $table) {
                $table->dropColumn('shift');
            });
        }

        if (Schema::hasColumn('inspections', 'shift')) {
            Schema::table('inspections', function (Blueprint $table) {
                $table->dropColumn('shift');
            });
        }
    }
};
