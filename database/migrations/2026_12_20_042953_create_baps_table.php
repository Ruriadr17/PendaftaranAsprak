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
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('durasi_jam');
            $table->string('materi');
            $table->enum('status', ['Menunggu lab', 'Diperiksa'])->default('Menunggu lab');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baps');
    }
};
