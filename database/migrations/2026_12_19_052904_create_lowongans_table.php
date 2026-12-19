<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('users');
            $table->foreignId('jurusan_id')->constrained('jurusan');
            $table->string('matkul');
            $table->unsignedSmallInteger('kuota');
            $table->text('syarat')->nullable();
            $table->date('tutup_pada');
            $table->boolean('ditutup')->default(false);
            $table->string('wa_seleksi_link')->nullable();
            $table->string('wa_asprak_link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};
