<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Bap;
use App\Models\Pengaturan;
use App\Models\RekapHonor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BapController extends Controller
{
    private function resolvePeriode(?string $bulanInput): Carbon
    {
        try {
            $kode = $bulanInput ?: now()->format('Y-m');
            return Carbon::createFromFormat('Y-m', $kode)->startOfMonth()->locale('id');
        } catch (\Throwable) {
            return now()->startOfMonth()->locale('id');
        }
    }

    /**
     * Lamaran asprak yang sedang aktif: sudah mengisi pendataan (terdata)
     * atau sudah berjalan. Status lain tidak boleh membuat BAP.
     */
    private function applicationAktif(): ?Application
    {
        return Application::where('user_id', Auth::id())
            ->whereIn('status', ['terdata', 'berjalan'])
            ->latest('id')
            ->first();
    }

    public function index(Request $request)
    {
        $userId = Auth::id();
        $periode = $this->resolvePeriode($request->query('bulan'));
        $bulanInput = $periode->format('Y-m');

        $baps = Bap::whereHas('application', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereYear('tanggal', $periode->year)
            ->whereMonth('tanggal', $periode->month)
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalJam = $baps->sum('durasi_jam');

        return view('mahasiswa.bap', compact('baps', 'totalJam', 'periode', 'bulanInput'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'materi' => 'required|string|max:255',
        ]);

        $application = $this->applicationAktif();

        if (! $application) {
            return back()->withErrors([
                'tanggal' => 'Lengkapi form pendataan di halaman Status dulu sebelum mengisi BAP.',
            ]);
        }

        $mulai = Carbon::parse($request->jam_mulai);
        $selesai = Carbon::parse($request->jam_selesai);
        $durasi = $mulai->diffInMinutes($selesai) / 60;

        Bap::create([
            'application_id' => $application->id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'materi' => $request->materi,
            'durasi_jam' => $durasi,
            'status' => 'Menunggu lab',
        ]);

        if ($application->status === 'terdata') {
            $application->update(['status' => 'berjalan']);
        }

        $bulanTujuan = Carbon::parse($request->tanggal)->format('Y-m');

        return redirect()
            ->route('mahasiswa.bap.index', ['bulan' => $bulanTujuan])
            ->with('success', 'BAP berhasil ditambahkan.');
    }

    public function ajukanRekap(Request $request)
    {
        $userId = Auth::id();
        $periode = $this->resolvePeriode($request->input('bulan'));
        $bulanKode = $periode->format('Y-m');

        // Tarif dibaca dari pengaturan lalu disalin ke rekap,
        // jadi rekap lama tidak berubah kalau tarif naik.
        $tarifPerJam = (int) (Pengaturan::where('key', 'tarif_per_jam')->value('value') ?? 25000);

        $baps = Bap::whereHas('application', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereYear('tanggal', $periode->year)
            ->whereMonth('tanggal', $periode->month)
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalJam = $baps->sum('durasi_jam');

        RekapHonor::updateOrCreate(
            [
                'user_id' => $userId,
                'bulan' => $bulanKode,
            ],
            [
                'label_bulan' => $periode->translatedFormat('M'),
                'total_jam' => $totalJam,
                'tarif_per_jam' => $tarifPerJam,
                'honor' => $totalJam * $tarifPerJam,
                'status_rekap' => 'Menunggu TTD',
            ]
        );

        return redirect()
            ->route('mahasiswa.bap.index', ['bulan' => $bulanKode])
            ->with('success', 'Rekap bulan ' . $periode->translatedFormat('F Y') . ' berhasil diajukan.');
    }
}
