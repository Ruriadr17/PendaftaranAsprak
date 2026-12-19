<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $si = Jurusan::where('nama', 'Sistem Informasi')->first();

        User::updateOrCreate(['email' => 'lab@kampus.ac.id'], [
            'name' => 'Staf Lab',
            'password' => 'password',
            'role' => 'admin_lab',
        ]);

        foreach ([['Bu Tita', '198001', 'tita'], ['Pak Budi', '198002', 'budi'], ['Bu Ayu', '198003', 'ayu']] as [$nama, $nip, $slug]) {
            User::updateOrCreate(['email' => "$slug@kampus.ac.id"], [
                'name' => $nama,
                'nim_nip' => $nip,
                'password' => 'password',
                'role' => 'dosen',
                'jurusan_id' => $si->id,
            ]);
        }
    }
}
