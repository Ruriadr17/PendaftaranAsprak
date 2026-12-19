<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('lowongan_id')->constrained('lowongan')->cascadeOnDelete();

            $table->decimal('ipk', 3, 2);
            $table->string('nilai_matkul', 2);      // tambahan: "Nilai Basis Data" di form melamar
            $table->enum('status', [
                'diajukan', 'revisi', 'diteruskan', 'diterima', 'ditolak',
                'terdata', 'berjalan', 'selesai', 'sertifikat',
            ])->default('diajukan');
            $table->text('catatan_revisi')->nullable();
            $table->enum('praktik_mengajar', ['lulus', 'kurang'])->nullable(); // tambahan: dinilai dosen

            // diisi di tahap berikutnya (pendataan, sertifikat)
            $table->string('no_hp')->nullable();
            $table->string('no_rekening')->nullable();
            $table->date('mulai')->nullable();
            $table->date('selesai')->nullable();
            $table->string('nomor_sertifikat')->nullable();
            $table->string('sertifikat_path')->nullable();

            $table->timestamps();

            // satu mahasiswa hanya boleh melamar satu kali per lowongan
            $table->unique(['user_id', 'lowongan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
