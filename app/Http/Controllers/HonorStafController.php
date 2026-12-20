<?php

namespace App\Http\Controllers;

use App\Models\RekapHonor;
use App\Models\Pengaturan;
use App\Exports\HonorExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class HonorStafController extends Controller
{
    public function index()
    {
        $tarif = Pengaturan::where('key', 'tarif_per_jam')->value('value') ?? 25000;
        $rekaps = RekapHonor::with('user')->where('bulan', 'Desember')->get();

        return view('staf.honor', compact('rekaps', 'tarif'));
    }

    public function simpanTarif(Request $request)
    {
        $request->validate(['tarif' => 'required|numeric|min:0']);

        Pengaturan::updateOrCreate(
            ['key' => 'tarif_per_jam'],
            ['value' => $request->tarif]
        );

        // Hitung ulang honor otomatis (total jam x tarif)
        $rekaps = RekapHonor::where('bulan', 'Desember')->get();
        foreach ($rekaps as $rekap) {
            $rekap->update([
                'tarif_per_jam' => $request->tarif,
                'total_honor' => $rekap->total_jam * $request->tarif,
            ]);
        }

        return back()->with('success', 'Tarif per jam berhasil diperbarui.');
    }

    public function cetakPdf($id)
    {
        $rekap = RekapHonor::with('user')->findOrFail($id);
        $pdf = Pdf::loadView('staf.pdf_rekap', compact('rekap'));
        return $pdf->download("Rekap_BAP_{$rekap->user->name}_{$rekap->bulan}.pdf");
    }

    public function exportExcel()
    {
        return Excel::download(new HonorExport, 'daftar_honor_desember.xlsx');
    }

    public function tandaiSelesai($id)
    {
        $rekap = RekapHonor::findOrFail($id);
        $rekap->update(['status_tugas' => 'Selesai']);
        return back()->with('success', 'Tugas selesai, sertifikat diterbitkan otomatis.');
    }
}
