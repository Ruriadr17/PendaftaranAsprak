<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Document;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BerkasController extends Controller
{
    public function index(Request $request)
    {
        $lamaran = Application::with(['user', 'lowongan.dosen', 'documents'])
            ->when($request->jurusan_id, fn ($q, $id) => $q->whereHas('lowongan', fn ($l) => $l->where('jurusan_id', $id)))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->get();

        return view('staf.berkas.index', [
            'lamaran' => $lamaran,
            'jurusan' => Jurusan::orderBy('nama')->get(),
        ]);
    }

    public function teruskan(Request $request, Application $application)
    {
        abort_unless($application->status === 'diajukan', 403, 'Lamaran ini tidak bisa diteruskan.');

        $data = $request->validate([
            'wa_seleksi_link' => ['required', 'url', 'starts_with:https://chat.whatsapp.com/'],
        ]);

        $application->lowongan->update(['wa_seleksi_link' => $data['wa_seleksi_link']]);
        $application->update(['status' => 'diteruskan', 'catatan_revisi' => null]);

        return back()->with('ok', "Lamaran {$application->user->name} diteruskan ke dosen.");
    }

    public function revisi(Request $request, Application $application)
    {
        abort_unless($application->status === 'diajukan', 403, 'Lamaran ini tidak bisa direvisi.');

        $data = $request->validate([
            'catatan_revisi' => 'required|string|max:500',
        ]);

        $application->update(['status' => 'revisi', 'catatan_revisi' => $data['catatan_revisi']]);

        return back()->with('ok', "Permintaan revisi dikirim ke {$application->user->name}.");
    }

    public function unduh(Document $document)
    {
        abort_unless(Storage::exists($document->path), 404);

        return Storage::response($document->path); // tampil di browser, file tetap privat
    }
}
