<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Jaga-jaga nomor ganda kalau dua staf menekan tombol hampir bersamaan.
// Lewati migration ini bila kolom nomor_sertifikat sudah unique di migration fondasi.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->unique('nomor_sertifikat');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropUnique(['nomor_sertifikat']);
        });
    }
};
