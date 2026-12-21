<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Jurusan;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SertifikatDemoSeeder extends Seeder
{
    public function run(): void
    {
        $jurusan = Jurusan::where('nama', 'Sistem Informasi')->firstOrFail();
        $dosen = User::where('email', 'tita@kampus.ac.id')->firstOrFail();

        $mahasiswa = User::updateOrCreate(['email' => 'dinda@kampus.ac.id'], [
            'name' => 'Dinda Pratiwi',
            'nim_nip' => '2210512001',
            'password' => 'password',
            'role' => 'mahasiswa',
            'jurusan_id' => $jurusan->id,
        ]);

        $lowongan = Lowongan::unguarded(fn () => Lowongan::firstOrCreate(
            ['dosen_id' => $dosen->id, 'matkul' => 'Basis Data (demo sertifikat)'],
            ['jurusan_id' => $jurusan->id, 'kuota' => 2, 'syarat' => 'IPK minimal 3,25', 'tutup_pada' => '2026-12-28'],
        ));

        $lamaran = Application::unguarded(fn () => Application::updateOrCreate(
            ['user_id' => $mahasiswa->id, 'lowongan_id' => $lowongan->id],
            [
                'ipk' => 3.62, 'nilai_matkul' => 'A', 'praktik_mengajar' => 'lulus',
                'status' => 'terdata', 'no_hp' => '081234567890', 'no_rekening' => '1234567890',
                'mulai' => '2026-12-01', 'selesai' => '2026-12-31',
                'nomor_sertifikat' => null, 'sertifikat_path' => null,
            ],
        ));

        // BAP: tiga pertemuan, sudah diperiksa staf lab.
        DB::table('baps')->where('application_id', $lamaran->id)->delete();
        foreach (['2026-12-03', '2026-12-10', '2026-12-17'] as $tanggal) {
            DB::table('baps')->insert([
                'application_id' => $lamaran->id,
                'tanggal' => $tanggal,
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'materi' => 'Praktikum Basis Data',
                'durasi_jam' => 2,
                'status' => 'Diperiksa',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Rekap bulanan: sudah ditandatangani dosen, tugas masih berjalan.
        DB::table('rekaps')->updateOrInsert(
            ['user_id' => $mahasiswa->id, 'bulan' => '2026-12'],
            [
                'label_bulan' => 'Des', 'total_jam' => 6, 'tarif_per_jam' => 25000, 'honor' => 150000,
                'status_rekap' => 'Sudah TTD', 'ditandatangani_pada' => now(),
                'status_tugas' => 'Berjalan', 'created_at' => now(), 'updated_at' => now(),
            ],
        );
    }
}
