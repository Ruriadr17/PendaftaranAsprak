<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $si = Jurusan::firstOrCreate(['nama' => 'Sistem Informasi']);

        User::updateOrCreate(
            ['email' => 'lab@kampus.ac.id'],
            [
                'name' => 'Staf Lab',
                'password' => Hash::make('12345678'),
                'role' => 'admin_lab',
            ]
        );

        foreach ([['Bu Tita', '198001', 'tita'], ['Pak Budi', '198002', 'budi'], ['Bu Ayu', '198003', 'ayu']] as [$nama, $nip, $slug]) {
            User::updateOrCreate(
                ['email' => "$slug@kampus.ac.id"],
                [
                    'name' => $nama,
                    'nim_nip' => $nip,
                    'password' => Hash::make('12345678'),
                    'role' => 'dosen',
                    'jurusan_id' => $si->id,
                ]
            );
        }

        User::updateOrCreate(
            ['email' => 'mhs@kampus.ac.id'],
            [
                'name' => 'Mahasiswa Contoh',
                'nim_nip' => '220001',
                'password' => Hash::make('12345678'),
                'role' => 'mahasiswa',
                'jurusan_id' => $si->id,
            ]
        );
    }
}
