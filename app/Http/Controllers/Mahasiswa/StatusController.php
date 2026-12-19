<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        $lamaran = Application::with('lowongan.dosen')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('mahasiswa.status', ['lamaran' => $lamaran]);
    }
}
