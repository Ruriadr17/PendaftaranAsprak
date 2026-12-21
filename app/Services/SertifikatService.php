<?php

namespace App\Services;

use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use RuntimeException;
use Throwable;


class SertifikatService
{
    /** Status lamaran yang boleh ditandai selesai (diisi Fitur 2 saat pendataan). */
    public const STATUS_SIAP = 'terdata';

    /** Nilai bawaan baps.status sebelum diperiksa staf lab (lihat migration baps). */
    public const BAP_BELUM_DIPERIKSA = 'Menunggu lab';

    /** Nilai rekaps.status_rekap setelah ditandatangani dosen (lihat migration rekaps). */
    public const REKAP_SUDAH_TTD = 'Sudah TTD';

    private const ROMAWI = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
        7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    /**
     * Alasan lamaran ini belum boleh ditandai selesai, atau null kalau sudah boleh.
     */
    public function alasanBelumBisa(Application $a): ?string
    {
        if ($a->status === 'sertifikat') {
            return 'Sertifikat sudah terbit.';
        }
        if ($a->status !== self::STATUS_SIAP) {
            return 'Belum terdata sebagai asprak.';
        }

        $bap = fn () => DB::table('baps')->where('application_id', $a->id);
        if (! $bap()->exists()) {
            return 'Belum ada BAP.';
        }
        if ($bap()->where('status', self::BAP_BELUM_DIPERIKSA)->exists()) {
            return 'Masih ada BAP yang belum diperiksa.';
        }

        $rekap = fn () => DB::table('rekaps')->where('user_id', $a->user_id);
        if (! $rekap()->exists()) {
            return 'Belum ada rekap bulanan.';
        }
        if ($rekap()->where('status_rekap', '!=', self::REKAP_SUDAH_TTD)->exists()) {
            return 'Ada rekap yang belum ditandatangani dosen.';
        }

        return null;
    }

    /**
     * Langkah fitur 4: tandai selesai, buat nomor, render PDF (dengan QR),
     * simpan file, lalu status menjadi "sertifikat". Semua atau tidak sama sekali.
     */
    public function terbitkan(Application $application): Application
    {
        $path = null;

        try {
            return DB::transaction(function () use ($application, &$path) {
                $a = Application::with(['user', 'lowongan.dosen'])
                    ->lockForUpdate()
                    ->findOrFail($application->id);

                if ($alasan = $this->alasanBelumBisa($a)) {
                    throw new RuntimeException($alasan);
                }

                // Periode tugas diambil dari BAP bila belum terisi.
                $a->mulai ??= DB::table('baps')->where('application_id', $a->id)->min('tanggal');
                $a->selesai ??= DB::table('baps')->where('application_id', $a->id)->max('tanggal');
                $a->status = 'selesai';
                $a->save();

                // samakan kolom "Tugas" di halaman Honor (Fitur 3): Berjalan -> Selesai.
                DB::table('rekaps')->where('user_id', $a->user_id)->update(['status_tugas' => 'Selesai']);

                // nomor, PDF, QR.
                $a->nomor_sertifikat = $this->buatNomor();
                $path = "sertifikat/sertifikat-{$a->id}.pdf";
                Storage::disk('local')->put($path, $this->renderPdf($a));

                $a->sertifikat_path = $path;
                $a->status = 'sertifikat';
                $a->save();

                return $a;
            });
        } catch (Throwable $e) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $e;
        }
    }

    /** Format: 014/LAB/XII/2026 (urut per tahun, bulan romawi dari tanggal terbit). */
    public function buatNomor(): string
    {
        $now = now();
        $tahun = $now->year;

        $terakhir = Application::where('nomor_sertifikat', 'like', "%/LAB/%/{$tahun}")
            ->pluck('nomor_sertifikat')
            ->map(fn ($n) => (int) explode('/', $n)[0])
            ->max();

        return sprintf('%03d/LAB/%s/%d', ($terakhir ?? 0) + 1, self::ROMAWI[$now->month], $tahun);
    }

    public function renderPdf(Application $a): string
    {
        // URL bertanda tangan: tujuan QR, bisa dibuka tanpa login tapi tidak bisa ditebak/diubah.
        $urlVerifikasi = URL::signedRoute('sertifikat.verifikasi', ['application' => $a->id]);

        $qr = (new Builder(
            writer: new PngWriter(),
            data: $urlVerifikasi,
            size: 220,
            margin: 0,
        ))->build()->getDataUri();

        return Pdf::loadView('sertifikat.pdf', [
            'lamaran' => $a,
            'qr' => $qr,
            'periode' => $this->periodeLengkap($a),
        ])->setPaper('a4', 'landscape')->output();
    }

    /** "1 Desember 2026 sampai 31 Desember 2026" */
    public function periodeLengkap(Application $a): string
    {
        return $this->tgl($a->mulai)->translatedFormat('j F Y')
            .' sampai '
            .$this->tgl($a->selesai)->translatedFormat('j F Y');
    }

    /** "Des 2026" atau "Nov – Des 2026" untuk tabel. */
    public function periodeSingkat(Application $a): string
    {
        $m = $this->tgl($a->mulai);
        $s = $this->tgl($a->selesai);

        if ($m->isSameMonth($s)) {
            return $m->translatedFormat('M Y');
        }
        if ($m->year === $s->year) {
            return $m->translatedFormat('M').' – '.$s->translatedFormat('M Y');
        }

        return $m->translatedFormat('M Y').' – '.$s->translatedFormat('M Y');
    }

    private function tgl($tanggal): Carbon
    {
        return Carbon::parse($tanggal)->locale('id');
    }
    
}
