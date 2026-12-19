<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Document;
use App\Models\Lowongan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class LamaranController extends Controller
{
    public function create(Request $request, Lowongan $lowongan)
    {
        $this->pastikanBisaMelamar($request, $lowongan);

        return view('mahasiswa.lamaran-form', ['lowongan' => $lowongan->load('dosen')]);
    }

    public function store(Request $request, Lowongan $lowongan)
    {
        $this->pastikanBisaMelamar($request, $lowongan);

        $data = $request->validate([
            'ipk'          => 'required|numeric|min:0|max:4',
            'nilai_matkul' => 'required|in:A,A-,B+,B,B-,C+,C,D,E',
            'cv'           => 'required|file|mimes:pdf|max:2048',
            'transkrip'    => 'required|file|mimes:pdf|max:2048',
        ]);

        $application = Application::create([
            'user_id'      => $request->user()->id,
            'lowongan_id'  => $lowongan->id,
            'ipk'          => $data['ipk'],
            'nilai_matkul' => $data['nilai_matkul'],
            'status'       => 'diajukan',
        ]);

        foreach (['cv', 'transkrip'] as $jenis) {
            Document::create([
                'application_id' => $application->id,
                'jenis'          => $jenis,
                'path'           => $request->file($jenis)->store("berkas/{$application->id}"),
            ]);
        }

        return redirect()->route('mahasiswa.status')->with('ok', 'Lamaran terkirim. Berkas Anda akan diperiksa lab.');
    }

    public function edit(Request $request, Application $application)
{
    $this->pastikanBisaRevisi($request, $application);

    return view('mahasiswa.lamaran-revisi', [
        'application' => $application->load(['lowongan.dosen', 'documents']),
    ]);
}

public function update(Request $request, Application $application)
{
    $this->pastikanBisaRevisi($request, $application);

    $data = $request->validate([
        'ipk'          => 'required|numeric|min:0|max:4',
        'nilai_matkul' => 'required|in:A,A-,B+,B,B-,C+,C,D,E',
        'cv'           => 'nullable|file|mimes:pdf|max:2048',
        'transkrip'    => 'nullable|file|mimes:pdf|max:2048',
    ]);

    foreach (['cv', 'transkrip'] as $jenis) {
        if (! $request->hasFile($jenis)) {
            continue; // tidak diunggah ulang: pakai berkas lama
        }

        $lama = $application->documents()->where('jenis', $jenis)->first();
        $pathBaru = $request->file($jenis)->store("berkas/{$application->id}");

        if ($lama) {
            Storage::delete($lama->path);
            $lama->update(['path' => $pathBaru]);
        } else {
            Document::create([
                'application_id' => $application->id,
                'jenis'          => $jenis,
                'path'           => $pathBaru,
            ]);
        }
    }

    $application->update([
        'ipk'            => $data['ipk'],
        'nilai_matkul'   => $data['nilai_matkul'],
        'status'         => 'diajukan',
        'catatan_revisi' => null,
    ]);

    return redirect()->route('mahasiswa.status')->with('ok', 'Berkas diperbaiki dan dikirim ulang ke lab.');
}

    private function pastikanBisaRevisi(Request $request, Application $application): void
    {
        abort_unless($application->user_id === $request->user()->id, 403);
        abort_unless($application->status === 'revisi', 403, 'Lamaran ini tidak sedang diminta revisi.');
    }

    private function pastikanBisaMelamar(Request $request, Lowongan $lowongan): void
    {
        abort_unless($lowongan->is_dibuka, 403, 'Lowongan sudah ditutup.');
        abort_unless($lowongan->jurusan_id === $request->user()->jurusan_id, 403, 'Lowongan bukan untuk jurusan Anda.');

        $sudah = Application::where('user_id', $request->user()->id)
            ->where('lowongan_id', $lowongan->id)->exists();
        abort_if($sudah, 403, 'Anda sudah melamar lowongan ini.');
    }
}
