@extends('layouts.app')

@section('navbar')
<nav class="navbar navbar-custom px-4 py-3">
    <div class="container-fluid">
        <span class="navbar-brand text-white fw-bold">Asprak Lab · Staf lab</span>
        <div class="d-flex align-items-center gap-2">
            <a href="#" class="nav-link-custom">Lowongan</a>
            <a href="#" class="nav-link-custom">Berkas</a>
            <a href="{{ route('staf.honor.index') }}" class="nav-link-custom nav-link-active">Honor</a>
            <a href="#" class="nav-link-custom">Keluar</a>
        </div>
    </div>
</nav>
@endsection

@section('content')
<h2 class="fw-bold mb-4" style="color: #0f172a;">Honor dan BAP</h2>

<form action="{{ route('staf.honor.tarif') }}" method="POST" class="d-flex align-items-end gap-2 mb-4">
    @csrf
    <div class="flex-grow-1">
        <label class="form-label text-secondary small">Tarif per jam (Rp)</label>
        <input type="number" name="tarif" class="form-control" value="{{ $tarif }}" required>
    </div>
    <button type="submit" class="btn btn-primary-custom">Simpan tarif</button>
    <a href="{{ route('staf.honor.excel') }}" class="btn btn-outline-custom text-decoration-none">Ekspor honor Excel</a>
</form>

<div class="card-table">
    <table class="table align-middle mb-0">
        <thead>
            <tr class="text-dark">
                <th>Asprak</th>
                <th>Bulan</th>
                <th>Jam (BAP)</th>
                <th>BAP</th>
                <th>Rekap dosen</th>
                <th>Honor</th>
                <th>Tugas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekaps as $r)
            <tr>
                <td>{{ $r->user->name }}</td>
                <td>{{ substr($r->bulan, 0, 3) }}</td>
                <td>{{ $r->total_jam }}</td>
                <td>
                    @if($r->status_bap == 'Diperiksa')
                        <span class="badge-diperiksa">Diperiksa</span>
                    @else
                        <span class="badge-menunggu">{{ $r->status_bap }}</span>
                    @endif
                </td>
                <td>
                    @if($r->status_rekap == 'Sudah TTD')
                        <span class="badge-diperiksa">Sudah TTD</span>
                    @elseif($r->status_rekap == 'Menunggu TTD')
                        <span class="badge-menunggu">Menunggu TTD</span>
                    @else
                        <span class="text-secondary small">Belum diajukan</span>
                    @endif
                </td>
                <td>Rp{{ number_format($r->total_honor, 0, ',', '.') }}</td>
                <td>
                    @if($r->status_rekap == 'Sudah TTD' && $r->status_tugas == 'Berjalan')
                        <form action="{{ route('staf.honor.selesai', $r->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-custom btn-sm">Tandai selesai</button>
                        </form>
                    @else
                        <span class="text-secondary">{{ $r->status_tugas }}</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
