<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Bap;
use App\Models\RekapHonor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RekapDosenController extends Controller
{
    private function periode(Request $request): string
    {
        $kode = $request->input('bulan', now()->format('Y-m'));

        return preg_match('/^\d{4}-\d{2}$/', $kode) ? $kode : now()->format('Y-m');
    }

    /** Rekap hanya milik asprak dari lowongan dosen yang login. */
    private function rekapDosen(string $bulan)
    {
        $mahasiswaIds = Application::whereHas('lowongan', fn ($q) => $q->where('dosen_id', Auth::id()))
            ->pluck('user_id');

        return RekapHonor::whereIn('user_id', $mahasiswaIds)->where('bulan', $bulan);
    }

    public function index(Request $request)
    {
        $bulan = $this->periode($request);

        $rekaps = $this->rekapDosen($bulan)
            ->with('user')
            ->whereIn('status_rekap', ['Menunggu TTD', 'Sudah TTD'])
            ->get();

        $periode = Carbon::createFromFormat('Y-m', $bulan)->locale('id');

        return view('dosen.rekap', compact('rekaps', 'bulan', 'periode'));
    }

    public function tandatangani(Request $request)
    {
        $bulan = $this->periode($request);
        $dosen = Auth::user();
        [$tahun, $bln] = explode('-', $bulan);

        $jumlah = DB::transaction(function () use ($bulan, $dosen, $tahun, $bln) {
            $menunggu = $this->rekapDosen($bulan)->where('status_rekap', 'Menunggu TTD');

            $userIds = (clone $menunggu)->pluck('user_id');

            // BAP asprak itu bulan ini (hanya dari lowongan dosen ini) jadi "Diperiksa"
            Bap::whereHas('application', function ($q) use ($userIds, $dosen) {
                    $q->whereIn('user_id', $userIds)
                      ->whereHas('lowongan', fn ($l) => $l->where('dosen_id', $dosen->id));
                })
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bln)
                ->update(['status' => 'Diperiksa']);

            return $menunggu->update([
                'status_rekap' => 'Sudah TTD',
                'ttd_dosen'    => $dosen->name,
                'signed_by'    => $dosen->id,
                'signed_at'    => now(),
            ]);
        });

        $label = Carbon::createFromFormat('Y-m', $bulan)->locale('id')->translatedFormat('F Y');

        return back()->with('success', $jumlah
            ? "{$jumlah} rekap bulan {$label} ditandatangani, BAP ditandai diperiksa."
            : "Tidak ada rekap {$label} yang menunggu tanda tangan.");
    }
}
