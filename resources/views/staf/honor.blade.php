@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4" style="color: #0f172a;">Honor dan BAP</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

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
            @forelse ($rekaps as $r)
            <tr>
                <td>{{ $r->user->name }}</td>
                <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $r->bulan)->locale('id')->translatedFormat('M') }}</td>
                <td>{{ rtrim(rtrim(number_format($r->total_jam, 2, ',', ''), '0'), ',') }}</td>
                <td>
                    @if ($r->bap_belum === 0)
                        <span class="badge-diperiksa">Diperiksa</span>
                    @else
                        <span class="badge-menunggu">{{ $r->bap_belum }} BAP belum</span>
                    @endif
                </td>
                <td>
                    @if ($r->status_rekap == 'Sudah TTD')
                        <span class="badge-diperiksa">Sudah TTD</span>
                    @elseif ($r->status_rekap == 'Menunggu TTD')
                        <span class="badge-menunggu">Menunggu TTD</span>
                    @else
                        <span class="text-secondary small">Belum diajukan</span>
                    @endif
                </td>
                <td>Rp{{ number_format($r->honor, 0, ',', '.') }}</td>
                <td>
                    @if ($r->status_tugas === 'Selesai')
                        <span class="text-secondary">Selesai</span>
                    @elseif ($r->status_rekap == 'Sudah TTD')
                        <form action="{{ route('staf.honor.selesai', $r->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-custom btn-sm">Tandai selesai</button>
                        </form>
                    @else
                        <span class="text-secondary">{{ $r->status_tugas }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-secondary py-3">Belum ada rekap bulan ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
