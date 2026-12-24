@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Rekap honor {{ $periode->translatedFormat('F Y') }}</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card-table mb-4">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Asprak</th>
                <th>Total jam</th>
                <th>Tarif/jam</th>
                <th>Honor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekaps as $r)
            <tr>
                <td>{{ $r->user->name }}</td>
                <td>{{ rtrim(rtrim(number_format($r->total_jam, 2, ',', ''), '0'), ',') }}</td>
                <td>Rp{{ number_format($r->tarif_per_jam, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($r->honor, 0, ',', '.') }}</td>
                <td>
                    @if ($r->status_rekap === 'Sudah TTD')
                        <span class="badge-diperiksa">Sudah TTD</span>
                    @else
                        <span class="badge-menunggu">Menunggu TTD</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-secondary py-3">Belum ada rekap bulan ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex align-items-center gap-4">
    <div class="ttd-box">
        <div class="small text-secondary mb-1">Tanda tangan tersimpan</div>
        <div class="fst-italic fw-medium fs-5">{{ auth()->user()->name }}</div>
    </div>
    <form action="{{ route('dosen.rekap.ttd') }}" method="POST">
        @csrf
        <input type="hidden" name="bulan" value="{{ $bulan }}">
        <button type="submit" class="btn btn-primary-custom">Tanda tangani rekap</button>
    </form>
</div>
@endsection
