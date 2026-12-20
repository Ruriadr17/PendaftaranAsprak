<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('bulan'); // Contoh: "2026-12"
            $table->string('label_bulan'); // Contoh: "Des"
            $table->integer('total_jam')->default(0);
            $table->integer('tarif_per_jam')->default(25000);
            $table->integer('honor')->default(0);
            $table->enum('status_rekap', ['Belum diajukan', 'Menunggu TTD', 'Sudah TTD'])->default('Belum diajukan');
            $table->string('tanda_tangan_dosen')->nullable();
            $table->timestamp('ditandatangani_pada')->nullable();
            $table->string('pdf_path')->nullable();
            $table->enum('status_tugas', ['Berjalan', 'Selesai'])->default('Berjalan');
            $table->timestamps();

            $table->unique(['user_id', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekaps');
    }
};
