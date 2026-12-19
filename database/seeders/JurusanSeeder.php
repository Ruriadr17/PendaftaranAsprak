<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Sistem Informasi', 'Teknik Informatika'] as $nama) {
            Jurusan::firstOrCreate(['nama' => $nama]);
        }
    }
}
