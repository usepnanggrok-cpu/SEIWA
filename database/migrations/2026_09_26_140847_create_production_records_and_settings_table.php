<?php

/**
 * File: database/migrations/2026_09_26_140847_create_production_records_and_settings_table.php
 * Fungsi: Migrasi database: Membuat tabel production records and settings table
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_09_26_140847_create_production_records_and_settings_table.php).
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
        // 1. Production Records Table
        Schema::create('production_records', function (Blueprint $table) {
            $table->id();
            $table->date('production_date')->index();
            $table->foreignId('part_id')->nullable()->constrained('master_parts')->nullOnDelete();
            $table->string('part_number')->index();
            $table->string('product_name')->nullable();
            $table->foreignId('line_id')->nullable()->constrained('master_lines')->nullOnDelete();
            $table->string('production_line')->index();
            $table->string('lot_number')->index();
            $table->integer('quantity')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['production_date', 'part_number', 'production_line', 'lot_number'], 'prod_unique_lot');
        });

        // 2. System Settings Table
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // 3. Add production_record_id to inspections table
        Schema::table('inspections', function (Blueprint $table) {
            $table->foreignId('production_record_id')->nullable()->after('id')->constrained('production_records')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            $table->dropForeign(['production_record_id']);
            $table->dropColumn('production_record_id');
        });

        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('production_records');
    }
};
