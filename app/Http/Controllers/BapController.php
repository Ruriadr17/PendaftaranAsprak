<?php

namespace App\Http\Controllers;

use App\Models\Bap;
use App\Models\RekapHonor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BapController extends Controller
{
    public function index()
    {
        $baps = Bap::where('user_id', Auth::id())
            ->whereMonth('tanggal', 12)
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalJam = $baps->sum('durasi_jam');

        return view('mahasiswa.bap', compact('baps', 'totalJam'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'materi' => 'required|string|max:255',
        ]);

        $mulai = Carbon::parse($request->jam_mulai);
        $selesai = Carbon::parse($request->jam_selesai);
        $durasi = $selesai->diffInHours($mulai);

        Bap::create([
            'user_id' => Auth::id(),
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'materi' => $request->materi,
            'durasi_jam' => $durasi,
            'status' => 'Menunggu lab',
        ]);

        return back()->with('success', 'BAP berhasil ditambahkan.');
    }

    public function ajukanRekap()
    {
        $baps = Bap::where('user_id', Auth::id())->whereMonth('tanggal', 12)->get();
        $totalJam = $baps->sum('durasi_jam');
        $belumDiperiksa = $baps->where('status', 'Menunggu lab')->count();

        RekapHonor::updateOrCreate(
            ['user_id' => Auth::id(), 'bulan' => 'Desember', 'tahun' => 2026],
            [
                'total_jam' => $totalJam,
                'total_honor' => $totalJam * 25000,
                'status_bap' => $belumDiperiksa > 0 ? '1 BAP belum' : 'Diperiksa',
                'status_rekap' => 'Menunggu TTD',
            ]
        );

        return back()->with('success', 'Rekap bulan ini berhasil diajukan.');
    }
}
