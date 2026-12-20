<?php

namespace App\Http\Controllers;

use App\Models\RekapHonor;
use Illuminate\Http\Request;

class RekapDosenController extends Controller
{
    public function index()
    {
        $rekaps = RekapHonor::with('user')
            ->where('bulan', 'Desember')
            ->whereIn('status_rekap', ['Menunggu TTD', 'Sudah TTD'])
            ->get();

        return view('dosen.rekap', compact('rekaps'));
    }

    public function tandatangani()
    {
        RekapHonor::where('bulan', 'Desember')
            ->where('status_rekap', 'Menunggu TTD')
            ->update([
                'status_rekap' => 'Sudah TTD',
                'ttd_dosen' => 'Bu Tita',
            ]);

        return back()->with('success', 'Seluruh rekap bulan Desember berhasil ditandatangani.');
    }
}
