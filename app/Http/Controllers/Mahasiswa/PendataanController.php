<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class PendataanController extends Controller
{
    public function store(Request $request, Application $application)
    {
        abort_unless($application->user_id === $request->user()->id, 403);
        abort_unless(in_array($application->status, ['diterima', 'terdata']), 403, 'Pendataan hanya untuk pelamar yang diterima.');

        $data = $request->validate([
            'no_hp'       => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'no_rekening' => ['required', 'string', 'regex:/^[0-9\-\s]{6,30}$/'],
        ]);

        $application->update($data + ['status' => 'terdata']);

        return redirect()->route('mahasiswa.status')->with('ok', 'Data asprak tersimpan.');
    }
}
