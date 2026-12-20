<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('baps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('materi');
            $table->integer('durasi_jam');
            $table->string('status')->default('Menunggu lab');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baps');
    }
};
