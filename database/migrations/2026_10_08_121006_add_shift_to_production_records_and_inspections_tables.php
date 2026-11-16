<?php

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
