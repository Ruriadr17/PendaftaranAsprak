<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Document;
use App\Models\Jurusan;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class LamaranSeeder extends Seeder
{
    public function run(): void
    {
        $si   = Jurusan::where('nama', 'Sistem Informasi')->first();
        $tita = User::where('email', 'tita@kampus.ac.id')->first();
        $budi = User::where('email', 'budi@kampus.ac.id')->first();

        // file PDF dummy supaya link CV/Transkrip bisa dibuka
        $pdf = "%PDF-1.1\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n"
             . "2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
             . "3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 200 100]>>endobj\n"
             . "trailer<</Root 1 0 R>>\n%%EOF";
        Storage::put('dokumen/dummy.pdf', $pdf);

        $basisData = Lowongan::updateOrCreate(
            ['matkul' => 'Basis Data', 'dosen_id' => $tita->id],
            [
                'jurusan_id' => $si->id, 'kuota' => 2,
                'syarat' => 'IPK minimal 3,25 dan nilai matkul minimal A-.',
                'tutup_pada' => now()->addDays(10), 'ditutup' => false,
                'wa_seleksi_link' => 'https://chat.whatsapp.com/seleksibasisdata',
            ]
        );

        $web = Lowongan::updateOrCreate(
            ['matkul' => 'Pemrograman Web', 'dosen_id' => $budi->id],
            [
                'jurusan_id' => $si->id, 'kuota' => 3,
                'syarat' => 'IPK minimal 3,00.',
                'tutup_pada' => now()->addDays(12), 'ditutup' => false,
                'wa_seleksi_link' => 'https://chat.whatsapp.com/web',
            ]
        );

        // [nama, nim, email, lowongan, ipk, nilai, status, praktik]
        $data = [
            ['Dinda Pratiwi', '2210512001', 'dinda',  $basisData, 3.62, 'A',  'diteruskan', null],
            ['Rafi Pratama',  '2210512002', 'rafi',   $basisData, 3.50, 'A',  'diteruskan', null],
            ['Nabila Putri',  '2210512003', 'nabila', $basisData, 3.10, 'B+', 'diteruskan', 'kurang'],
            ['Sari Wulandari','2210512004', 'sari',   $basisData, 3.40, 'A-', 'diterima',   'lulus'],
            ['Bima Saputra',  '2210512005', 'bima',   $web,       3.30, 'A',  'diteruskan', null],
        ];

        foreach ($data as [$nama, $nim, $slug, $lowongan, $ipk, $nilai, $status, $praktik]) {
            $mhs = User::updateOrCreate(['email' => "$slug@mhs.kampus.ac.id"], [
                'name' => $nama, 'nim_nip' => $nim, 'password' => 'password',
                'role' => 'mahasiswa', 'jurusan_id' => $si->id,
            ]);

            $app = Application::updateOrCreate(
                ['user_id' => $mhs->id, 'lowongan_id' => $lowongan->id],
                ['ipk' => $ipk, 'nilai_matkul' => $nilai, 'status' => $status, 'praktik_mengajar' => $praktik]
            );

            foreach (['cv', 'transkrip'] as $jenis) {
                Document::updateOrCreate(
                    ['application_id' => $app->id, 'jenis' => $jenis],
                    ['path' => 'dokumen/dummy.pdf']
                );
            }
        }

        $basisData->update(['wa_asprak_link' => 'https://chat.whatsapp.com/asprakbasisdata']);
    }
}
