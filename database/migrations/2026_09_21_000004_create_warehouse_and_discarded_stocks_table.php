<?php

/**
 * File: database/migrations/2026_09_21_000004_create_warehouse_and_discarded_stocks_table.php
 * Fungsi: Migrasi database: Membuat tabel warehouse and discarded stocks table
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_09_21_000004_create_warehouse_and_discarded_stocks_table.php).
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
        Schema::create('warehouse_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique();
            $table->foreignId('inspection_id')->nullable()->unique()->constrained('inspections')->nullOnDelete();
            $table->string('part_number');
            $table->string('product_name');
            $table->string('lot_number');
            $table->integer('quantity')->default(0);
            $table->integer('available_stock')->default(0);
            $table->enum('status', ['Lulus', 'Reject', 'Karantina', 'Dipindahkan', 'Keluar'])->default('Lulus');
            $table->string('location')->default('Gudang Utama');
            $table->date('entry_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('part_number');
            $table->index('location');
            $table->index('entry_date');
        });

        Schema::create('discarded_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->unique()->constrained('inspections')->cascadeOnDelete();
            $table->foreignId('part_id')->nullable()->constrained('master_parts')->nullOnDelete();
            $table->string('part_number');
            $table->string('product_name');
            $table->string('lot_number');
            $table->foreignId('line_id')->nullable()->constrained('master_lines')->nullOnDelete();
            $table->string('production_line');
            $table->integer('quantity')->default(0);
            $table->foreignId('defect_id')->nullable()->constrained('master_defects')->nullOnDelete();
            $table->string('defect_name')->nullable();
            $table->text('reject_reason')->nullable();
            $table->string('action')->default('DIBUANG');
            $table->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('discarded_date');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('part_number');
            $table->index('production_line');
            $table->index('discarded_date');
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discarded_stocks');
        Schema::dropIfExists('warehouse_stocks');
    }
};
