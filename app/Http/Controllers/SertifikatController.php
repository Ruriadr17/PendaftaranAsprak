<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Services\SertifikatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SertifikatController extends Controller
{
    public function __construct(private SertifikatService $service)
    {
    }

    /** Mahasiswa: halaman "Sertifikat saya" (route dijaga role:mahasiswa). */
    public function index(Request $request)
    {
        $daftar = Application::with('lowongan.dosen')
            ->where('user_id', $request->user()->id)
            ->where('status', 'sertifikat')
            ->latest('updated_at')
            ->get();

        return view('sertifikat.index', [
            'daftar' => $daftar,
            'terbaru' => $daftar->first(),
            'service' => $this->service,
        ]);
    }

    /** Staf lab: daftar asprak yang siap atau sudah selesai (route dijaga role:admin_lab). */
    public function staf()
    {
        $daftar = Application::with('user', 'lowongan.dosen')
            ->whereIn('status', [SertifikatService::STATUS_SIAP, 'sertifikat'])
            ->orderByRaw("case when status = 'sertifikat' then 1 else 0 end")
            ->latest('updated_at')
            ->get();

        $alasan = $daftar->mapWithKeys(fn ($a) => [$a->id => $this->service->alasanBelumBisa($a)]);

        return view('sertifikat.staf', compact('daftar', 'alasan'));
    }

    /** Buka PDF di tab baru. */
    public function lihat(Application $application): StreamedResponse
    {
        $this->izinkan($application);

        return Storage::disk('local')->response(
            $application->sertifikat_path,
            $this->namaFile($application),
            ['Content-Type' => 'application/pdf'],
            'inline'
        );
    }

    /** Unduh PDF. */
    public function unduh(Application $application): StreamedResponse
    {
        $this->izinkan($application);

        return Storage::disk('local')->download(
            $application->sertifikat_path,
            $this->namaFile($application)
        );
    }

    /** Staf lab: tombol "Tandai selesai" (langkah 12 + 13). */
    public function tandaiSelesai(Application $application): RedirectResponse
    {
        try {
            $a = $this->service->terbitkan($application);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('ok', "Sertifikat {$a->nomor_sertifikat} terbit untuk {$a->user->name}.");
    }

    /** Publik: tujuan QR. Dijaga middleware "signed", jadi tidak perlu login. */
    public function verifikasi(Application $application)
    {
        abort_unless($application->status === 'sertifikat', 404);

        $application->load('user', 'lowongan.dosen');

        return view('sertifikat.verifikasi', [
            'lamaran' => $application,
            'periode' => $this->service->periodeLengkap($application),
        ]);
    }

    /** Hanya pemilik sertifikat atau staf lab yang boleh membuka/mengunduh file. */
    private function izinkan(Application $a): void
    {
        $user = auth()->user();

        abort_unless($a->user_id === $user->id || $user->role === 'admin_lab', 403);
        abort_unless(
            $a->status === 'sertifikat'
            && $a->sertifikat_path
            && Storage::disk('local')->exists($a->sertifikat_path),
            404
        );
    }

    private function namaFile(Application $a): string
    {
        $a->loadMissing('user', 'lowongan');

        return Str::slug("sertifikat asprak {$a->lowongan->matkul} {$a->user->name}").'.pdf';
    }
}
