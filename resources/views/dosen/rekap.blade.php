@extends('layouts.app')

@section('navbar')
<nav class="navbar navbar-custom px-4 py-3">
    <div class="container-fluid">
        <span class="navbar-brand text-white fw-bold">Asprak Lab · Dosen</span>
        <div class="d-flex align-items-center gap-2">
            <a href="#" class="nav-link-custom">Seleksi</a>
            <a href="{{ route('dosen.rekap.index') }}" class="nav-link-custom nav-link-active">Rekap</a>
            <a href="#" class="nav-link-custom">Keluar</a>
        </div>
    </div>
</nav>
@endsection

@section('content')
<h2 class="fw-bold mb-4" style="color: #0f172a;">Rekap honor Desember</h2>

<div class="card-table mb-4">
    <table class="table align-middle mb-0">
        <thead>
            <tr class="text-dark">
                <th>Asprak</th>
                <th>Total jam</th>
                <th>Tarif/jam</th>
                <th>Honor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekaps as $r)
            <tr>
                <td>{{ $r->user->name }}</td>
                <td>{{ $r->total_jam }}</td>
                <td>Rp{{ number_format($r->tarif_per_jam, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($r->total_honor, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex align-items-center gap-4">
    <div class="ttd-box">
        <div class="small text-secondary mb-1">Tanda tangan tersimpan</div>
        <div class="fst-italic fw-medium fs-5">Bu Tita</div>
    </div>
    <form action="{{ route('dosen.rekap.ttd') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary-custom">Tanda tangani rekap</button>
    </form>
</div>
@endsection
