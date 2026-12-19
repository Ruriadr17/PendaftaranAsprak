<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $jurusanId = $request->input('jurusan_id', $request->user()->jurusan_id);

        $lowongan = Lowongan::dibuka()->with('dosen')
            ->where('jurusan_id', $jurusanId)
            ->when($request->q, fn ($q, $kata) => $q->where('matkul', 'like', "%$kata%"))
            ->orderBy('tutup_pada')
            ->get();

        return view('mahasiswa.lowongan', [
            'lowongan'  => $lowongan,
            'jurusan'   => Jurusan::orderBy('nama')->get(),
            'jurusanId' => $jurusanId,
        ]);
    }
}
