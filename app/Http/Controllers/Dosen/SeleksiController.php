<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Lowongan;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SeleksiController extends Controller
{
    // status yang sudah memakai jatah kuota
    private const TERISI = ['diterima', 'terdata', 'berjalan', 'selesai', 'sertifikat'];

    public function index()
    {
        $lowongan = Lowongan::where('dosen_id', auth()->id())
            ->withCount(['applications as terisi' => fn ($q) => $q->whereIn('status', self::TERISI)])
            ->get();

        return view('dosen.seleksi.index', compact('lowongan'));
    }

    public function show(Lowongan $lowongan)
    {
        abort_unless($lowongan->dosen_id === auth()->id(), 403);

        $pelamar = $lowongan->applications()
            ->with(['user', 'documents'])
            ->whereIn('status', array_merge(['diteruskan', 'ditolak'], self::TERISI))
            ->get();

        $terisi = $pelamar->whereIn('status', self::TERISI)->count();

        return view('dosen.seleksi.show', compact('lowongan', 'pelamar', 'terisi'));
    }

    public function nilai(Request $request, Application $application)
    {
        abort_unless($application->lowongan->dosen_id === auth()->id(), 403);
        abort_unless($application->status === 'diteruskan', 403, 'Lamaran ini tidak bisa dinilai.');

        $data = $request->validate([
            'praktik_mengajar' => ['required', 'in:lulus,kurang'],
        ]);

        $application->update($data);

        return back()->with('ok', "Penilaian {$application->user->name} disimpan.");
    }

    public function keputusan(Request $request, Application $application)
    {
        abort_unless($application->lowongan->dosen_id === auth()->id(), 403);
        abort_unless($application->status === 'diteruskan', 403, 'Keputusan sudah diambil.');

        $keputusan = $request->validate([
            'keputusan' => ['required', 'in:terima,tolak'],
        ])['keputusan'];

        if ($keputusan === 'tolak') {
            $application->update(['status' => 'ditolak']);
            return back()->with('ok', "{$application->user->name} ditolak.");
        }

        if (is_null($application->praktik_mengajar)) {
            return back()->with('error', "Nilai praktik mengajar {$application->user->name} dulu sebelum diterima.");
        }

        $penuh = false;

        DB::transaction(function () use ($application, &$penuh) {
            $lowongan = Lowongan::lockForUpdate()->find($application->lowongan_id);
            $terisi = $lowongan->applications()->whereIn('status', self::TERISI)->count();

            if ($terisi >= $lowongan->kuota) {
                $penuh = true;
                return;
            }

            $application->update(['status' => 'diterima']);
        });

        if ($penuh) {
            $kuota = $application->lowongan->kuota;
            return back()->with('error', "Kuota {$application->lowongan->matkul} sudah penuh ({$kuota} dari {$kuota}). {$application->user->name} tidak bisa diterima.");
        }

        return back()->with('ok', "{$application->user->name} diterima.");
    }

    public function simpanLink(Request $request, Lowongan $lowongan)
    {
        abort_unless($lowongan->dosen_id === auth()->id(), 403);

        $data = $request->validate([
            'wa_asprak_link' => ['required', 'url', 'starts_with:https://chat.whatsapp.com/'],
        ]);

        $lowongan->update($data);

        return back()->with('ok', 'Link grup asprak disimpan.');
    }

    public function dokumen(Document $document)
    {
        abort_unless($document->application->lowongan->dosen_id === auth()->id(), 403);
        abort_unless(Storage::exists($document->path), 404);

        return Storage::response($document->path);
    }
}
