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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim_nip')->nullable()->unique()->after('name');
            $table->enum('role', ['mahasiswa', 'dosen', 'admin_lab'])->default('mahasiswa')->after('password');
            $table->foreignId('jurusan_id')->nullable()->after('role')->constrained('jurusan')->nullOnDelete();
            $table->string('ttd_path')->nullable()->after('jurusan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('jurusan_id');
            $table->dropColumn(['nim_nip', 'role', 'ttd_path']);
        });
    }
};
