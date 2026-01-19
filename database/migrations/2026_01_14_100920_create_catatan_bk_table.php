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
        Schema::create('catatan_bk', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('siswa_id');
            $table->foreign('siswa_id')
                ->references('id')
                ->on('siswas') // <- PENTING
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->enum('jenis', [
                'pelanggaran',
                'konseling',
                'pembinaan'
            ]);

            $table->enum('kategori', [
                'ringan',
                'sedang',
                'berat'
            ]);

            $table->text('deskripsi');

            $table->text('tindak_lanjut')->nullable();

            $table->integer('poin')->default(0);

            $table->unsignedBigInteger('dibuat_oleh');
            $table->foreign('dibuat_oleh')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatan_bk');
    }
};
