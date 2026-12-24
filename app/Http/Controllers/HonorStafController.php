<?php

namespace App\Http\Controllers;

use App\Exports\HonorExport;
use App\Models\Application;
use App\Models\Bap;
use App\Models\Pengaturan;
use App\Models\RekapHonor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class HonorStafController extends Controller
{
    private function periode(Request $request): string
    {
        $kode = $request->input('bulan', now()->format('Y-m'));

        return preg_match('/^\d{4}-\d{2}$/', $kode) ? $kode : now()->format('Y-m');
    }

    public function index(Request $request)
    {
        $bulan = $this->periode($request);
        $tarif = Pengaturan::where('key', 'tarif_per_jam')->value('value') ?? 25000;
        [$tahun, $bln] = explode('-', $bulan);

        $rekaps = RekapHonor::with('user')
            ->where('bulan', $bulan)
            ->orderBy('user_id')
            ->get()
            ->each(function ($r) use ($tahun, $bln) {
                $r->bap_belum = Bap::whereHas('application', fn ($q) => $q->where('user_id', $r->user_id))
                    ->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bln)
                    ->where('status', '!=', 'Diperiksa')
                    ->count();
            });

        return view('staf.honor', compact('rekaps', 'tarif', 'bulan'));
    }

    public function simpanTarif(Request $request)
    {
        $request->validate(['tarif' => 'required|numeric|min:0']);

        // Hanya berlaku untuk rekap BARU. Rekap lama tidak disentuh,
        // karena tarifnya sudah disalin saat rekap dibuat.
        Pengaturan::updateOrCreate(
            ['key' => 'tarif_per_jam'],
            ['value' => $request->tarif]
        );

        return back()->with('success', 'Tarif per jam diperbarui. Berlaku untuk rekap yang diajukan setelah ini.');
    }

    public function cetakPdf($id)
    {
        $rekap = RekapHonor::with('user')->findOrFail($id);
        $pdf = Pdf::loadView('staf.pdf_rekap', compact('rekap'));

        return $pdf->download("Rekap_BAP_{$rekap->user->name}_{$rekap->bulan}.pdf");
    }

    public function exportExcel()
    {
        return Excel::download(new HonorExport, 'daftar_honor.xlsx');
    }

    public function tandaiSelesai($id)
    {
        $rekap = RekapHonor::findOrFail($id);

        abort_unless($rekap->status_rekap === 'Sudah TTD', 403, 'Rekap belum ditandatangani dosen.');

        $rekap->update(['status_tugas' => 'Selesai']);

        // Lamaran naik ke "selesai", dan tanggal mulai/selesai diisi dari BAP
        // pertama dan terakhir (dipakai sertifikat).
        $applications = Application::where('user_id', $rekap->user_id)
            ->whereIn('status', ['diterima', 'terdata', 'berjalan'])
            ->get();

        foreach ($applications as $app) {
            $bap = Bap::where('application_id', $app->id);

            $app->update([
                'status'  => 'selesai',
                'mulai'   => $app->mulai ?? $bap->min('tanggal'),
                'selesai' => $app->selesai ?? $bap->max('tanggal'),
            ]);
        }

        return back()->with('success', 'Tugas ditandai selesai.');
    }
}
