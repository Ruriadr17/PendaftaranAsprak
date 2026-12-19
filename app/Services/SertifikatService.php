<?php

namespace App\Services;

use App\Models\Application;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use RuntimeException;
use Throwable;

/**
 * Fitur 4: Sertifikat (langkah 12-14).
 * Memakai kolom yang sudah ada di tabel applications:
 * status, mulai, selesai, nomor_sertifikat, sertifikat_path.
 */
class SertifikatService
{
    private const ROMAWI = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
        7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    /**
     * Mengembalikan alasan kenapa lamaran belum boleh ditandai selesai,
     * atau null kalau sudah boleh.
     *
     * Asumsi relasi di model Application (dibuat Orang 3 / fondasi):
     * baps() dan rekaps(). Sesuaikan nama relasinya bila berbeda.
     */
    public function alasanBelumBisa(Application $a): ?string
    {
        if ($a->status === 'sertifikat') {
            return 'Sertifikat sudah terbit.';
        }
        if (! in_array($a->status, ['terdata', 'berjalan'], true)) {
            return 'Status lamaran harus terdata atau berjalan.';
        }
        // if (! $a->baps()->exists()) {
        //     return 'Belum ada BAP.';
        // }
        // if ($a->baps()->whereNull('diperiksa_at')->exists()) {
        //     return 'Masih ada BAP yang belum diperiksa.';
        // }
        // if (! $a->rekaps()->exists()) {
        //     return 'Belum ada rekap bulanan.';
        // }
        // if ($a->rekaps()->whereNull('signed_at')->exists()) {
        //     return 'Ada rekap yang belum ditandatangani dosen.';
        // }

        return null;
    }

    /**
     * Tandai selesai, buat nomor, render PDF (dengan QR),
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

                // Langkah 12: selesai. Periode diambil dari BAP kalau belum terisi.
                $a->mulai ??= $a->baps()->min('tanggal');
                $a->selesai ??= $a->baps()->max('tanggal');
                $a->status = 'selesai';
                $a->save();

                // Langkah 13: nomor, PDF, QR.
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
            'ttd' => $this->ttdDosen($a->lowongan->dosen),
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

    /** "Des 2026" atau "Nov – Des 2026" untuk tabel mahasiswa. */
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

    /** Tanda tangan dosen (users.ttd_path) sebagai data URI, atau null kalau belum ada. */
    private function ttdDosen(?User $dosen): ?string
    {
        if (! $dosen || ! $dosen->ttd_path) {
            return null;
        }

        // Disk tempat ttd disimpan ditentukan Orang 2/3; dicek dua-duanya.
        foreach (['public', 'local'] as $disk) {
            $storage = Storage::disk($disk);
            if ($storage->exists($dosen->ttd_path)) {
                return 'data:'.$storage->mimeType($dosen->ttd_path).';base64,'
                    .base64_encode($storage->get($dosen->ttd_path));
            }
        }

        return null;
    }
}
