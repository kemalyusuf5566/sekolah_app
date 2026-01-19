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
        Schema::table('catatan_bk', function (Blueprint $table) {
            $table->foreignId('semester_id')
                ->nullable()
                ->after('siswa_id')
                ->constrained('semester')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('catatan_bk', function (Blueprint $table) {
            $table->dropForeign(['semester_id']);
            $table->dropColumn('semester_id');
        });
    }
};
