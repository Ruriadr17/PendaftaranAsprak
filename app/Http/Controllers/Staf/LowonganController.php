<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LowonganController extends Controller
{
    private function rules(): array
    {
        return [
            'matkul'     => 'required|string|max:100',
            'dosen_id'   => ['required', Rule::exists('users', 'id')->where('role', 'dosen')],
            'jurusan_id' => 'required|exists:jurusan,id',
            'kuota'      => 'required|integer|min:1|max:50',
            'tutup_pada' => 'required|date|after_or_equal:today',
            'syarat'     => 'nullable|string|max:1000',
        ];
    }

    private function formData(): array
    {
        return [
            'dosen'   => User::where('role', 'dosen')->orderBy('name')->get(),
            'jurusan' => Jurusan::orderBy('nama')->get(),
        ];
    }

    public function index()
    {
        return view('staf.lowongan.index', $this->formData() + [
            'lowongan' => Lowongan::with('dosen')->latest('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Lowongan::create($request->validate($this->rules()));

        return redirect()->route('staf.lowongan.index')->with('ok', 'Lowongan disimpan.');
    }

    public function edit(Lowongan $lowongan)
    {
        return view('staf.lowongan.edit', $this->formData() + ['lowongan' => $lowongan]);
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $rules = $this->rules();
        $rules['tutup_pada'] = 'required|date'; // saat ubah, boleh tanggal lama

        $lowongan->update($request->validate($rules));

        return redirect()->route('staf.lowongan.index')->with('ok', 'Lowongan diperbarui.');
    }

    public function tutup(Lowongan $lowongan)
    {
        $lowongan->update(['ditutup' => true]);

        return back()->with('ok', 'Lowongan ditutup.');
    }
}
