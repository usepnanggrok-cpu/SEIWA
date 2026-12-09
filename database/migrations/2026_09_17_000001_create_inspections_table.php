<?php

/**
 * File: database/migrations/2026_09_17_000001_create_inspections_table.php
 * Fungsi: Migrasi database: Membuat tabel inspections table
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_09_17_000001_create_inspections_table.php).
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
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->string('inspection_code')->unique();
            $table->string('part_number');
            $table->string('product_name');
            $table->string('type_model')->nullable();
            $table->string('customer')->nullable();
            $table->string('lot_number');
            $table->date('production_date')->nullable();
            $table->string('production_line');
            $table->integer('quantity')->default(1);
            $table->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('inspection_date')->nullable();
            $table->date('deadline')->nullable();
            $table->enum('priority', ['Rendah', 'Sedang', 'Tinggi', 'Kritis'])->default('Sedang');
            $table->enum('status', ['Masuk', 'Inspeksi', 'Pengujian', 'Review', 'Lulus', 'Ditolak'])->default('Masuk');
            $table->integer('progress')->default(0);
            $table->integer('ok_quantity')->default(0);
            $table->integer('ng_quantity')->default(0);
            $table->text('defect')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Indexes for fast searching & filtering
            $table->index('status');
            $table->index('priority');
            $table->index('production_line');
            $table->index('inspector_id');
            $table->index('part_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
