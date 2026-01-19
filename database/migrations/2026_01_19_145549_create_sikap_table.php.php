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
        Schema::create('sikap', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswas')
                ->cascadeOnDelete();

            $table->foreignId('semester_id')
                ->constrained('semester')
                ->cascadeOnDelete();

            $table->enum('kategori', [
                'buruk',
                'kurang',
                'cukup',
                'baik',
                'sangat_baik'
            ]);

            $table->text('deskripsi')->nullable();

            $table->foreignId('diinput_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
