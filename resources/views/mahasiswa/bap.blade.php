@extends('layouts.app')

@section('navbar')
<nav class="navbar navbar-custom px-4 py-3">
    <div class="container-fluid">
        <span class="navbar-brand text-white fw-bold">Asprak Lab · Mahasiswa</span>
        <div class="d-flex align-items-center gap-2">
            <a href="#" class="nav-link-custom">Lowongan</a>
            <a href="#" class="nav-link-custom">Status</a>
            <a href="{{ route('mahasiswa.bap.index') }}" class="nav-link-custom nav-link-active">BAP</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                @csrf
                <button type="submit" class="nav-link-custom btn btn-link p-0 border-0">Keluar</button>
            </form>
        </div>
    </div>
</nav>
@endsection

@section('content')
<h2 class="fw-bold mb-4" style="color: #0f172a;">BAP Desember</h2>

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
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', '2026-12-18') }}" required>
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
        <button type="submit" class="btn btn-primary-custom">Ajukan rekap bulan ini</button>
    </form>
</div>
@endsection
