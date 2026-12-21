@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="fw-bold mb-0" style="color: #0f172a;">
        BAP {{ $periode->translatedFormat('F Y') }}
    </h2>

    <form action="{{ route('mahasiswa.bap.index') }}" method="GET" class="d-flex align-items-center gap-2">
        <input type="month"
               name="bulan"
               class="form-control w-auto"
               value="{{ $bulanInput }}">
        <button type="submit" class="btn btn-outline-custom">Lihat</button>
    </form>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('mahasiswa.bap.store') }}" method="POST" class="row g-3 align-items-end mb-4">
    @csrf
    <div class="col-md-3">
        <label class="form-label text-secondary small">Tanggal</label>
        <input type="date"
               name="tanggal"
               class="form-control"
               value="{{ old('tanggal', $bulanInput . '-01') }}"
               required>
    </div>
    <div class="col-md-2">
        <label class="form-label text-secondary small">Mulai</label>
        <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai', '08:00') }}" required>
    </div>
    <div class="col-md-2">
        <label class="form-label text-secondary small">Selesai</label>
        <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai', '10:00') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label text-secondary small">Materi</label>
        <input type="text" name="materi" class="form-control" value="{{ old('materi') }}" placeholder="Join dan subquery" required>
    </div>
    <div class="col-md-1">
        <button type="submit" class="btn btn-primary-custom w-100">Tambah</button>
    </div>
</form>

<div class="card-table mb-4">
    <table class="table align-middle mb-0">
        <thead>
            <tr class="text-dark">
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Materi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($baps as $bap)
            <tr>
                <td>{{ \Carbon\Carbon::parse($bap->tanggal)->translatedFormat('d M') }}</td>
                <td>{{ substr($bap->jam_mulai, 0, 5) }}–{{ substr($bap->jam_selesai, 0, 5) }}</td>
                <td>{{ $bap->materi }}</td>
                <td>
                    @if($bap->status == 'Diperiksa')
                        <span class="badge-diperiksa">Diperiksa</span>
                    @else
                        <span class="badge-menunggu">Menunggu lab</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-secondary py-3">Belum ada data BAP bulan ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex align-items-center gap-3">
    <span class="fw-medium">Total jam: <strong>{{ $totalJam }}</strong></span>
    <form action="{{ route('mahasiswa.bap.ajukan') }}" method="POST" class="m-0">
        @csrf
        <input type="hidden" name="bulan" value="{{ $bulanInput }}">
        <button type="submit" class="btn btn-primary-custom">Ajukan rekap bulan ini</button>
    </form>
</div>
@endsection
