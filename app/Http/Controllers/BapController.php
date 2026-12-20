<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Bap;
use App\Models\RekapHonor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BapController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $bulan = 12;

        $baps = Bap::whereHas('application', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereMonth('tanggal', $bulan)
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

        $userId = Auth::id();

        $application = Application::where('user_id', $userId)
            ->latest('id')
            ->first();

        if (! $application) {
            return back()->withErrors(['tanggal' => 'Data lamaran/asprak belum ditemukan.']);
        }

        $mulai = Carbon::parse($request->jam_mulai);
        $selesai = Carbon::parse($request->jam_selesai);
        $durasi = $selesai->diffInHours($mulai);

        Bap::create([
            'application_id' => $application->id,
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
        $userId = Auth::id();
        $bulan = 12;

        $baps = Bap::whereHas('application', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalJam = $baps->sum('durasi_jam');
        $belumDiperiksa = $baps->where('status', '!=', 'Diperiksa')->count();

        RekapHonor::updateOrCreate(
            ['user_id' => $userId, 'bulan' => 'Desember', 'tahun' => 2026],
            [
                'total_jam' => $totalJam,
                'total_honor' => $totalJam * 25000,
                'status_bap' => $belumDiperiksa > 0 ? $belumDiperiksa . ' BAP belum' : 'Diperiksa',
                'status_rekap' => 'Menunggu TTD',
            ]
        );

        return back()->with('success', 'Rekap bulan ini berhasil diajukan.');
    }
}
