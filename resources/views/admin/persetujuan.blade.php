@extends('layouts.app')
@section('title', 'Persetujuan')

@php
    // Data contoh, nanti diganti dari database
    $menunggu = [
        ['nama' => 'Rudi',   'ruang' => 'Lab Komputer 3',  'waktu' => '17 Des, 09:00-12:00', 'status' => 'Menunggu'],
        ['nama' => 'Dinda',  'ruang' => 'Aula B',          'waktu' => '16 Des, 08:00-10:00', 'status' => 'Menunggu'],
        ['nama' => 'Halida', 'ruang' => 'Proyektor Epson', 'waktu' => '18 Des, 13:00-16:00', 'status' => 'Menunggu'],
    ];
    $riwayat = [
        ['nama' => 'Sari', 'ruang' => 'Aula B',         'waktu' => '10 Des, 13:00-15:00', 'status' => 'Disetujui'],
        ['nama' => 'Bima', 'ruang' => 'Lab Komputer 2', 'waktu' => '9 Des, 08:00-10:00',  'status' => 'Ditolak'],
    ];
    $warna = ['Menunggu' => 'text-warning-emphasis', 'Disetujui' => 'text-success', 'Ditolak' => 'text-danger'];
    $tab = ['menunggu' => $menunggu, 'riwayat' => $riwayat];
@endphp

@section('content')
    <h4 class="fw-bold mb-3">Persetujuan peminjaman</h4>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <ul class="nav nav-pills gap-2 mb-3">
                <li class="nav-item">
                    <button class="nav-link active py-1 small" data-bs-toggle="pill" data-bs-target="#tab-menunggu">Menunggu</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link py-1 small" data-bs-toggle="pill" data-bs-target="#tab-riwayat">Riwayat keputusan</button>
                </li>
            </ul>

            <div class="tab-content">
                @foreach ($tab as $key => $rows)
                    <div class="tab-pane fade {{ $key === 'menunggu' ? 'show active' : '' }}" id="tab-{{ $key }}">
                        <div class="table-responsive">
                            <table class="table table-sm align-middle small mb-0">
                                <thead>
                                    <tr>
                                        <th>Pemohon</th><th>Ruang/alat</th><th>Waktu</th>
                                        <th>Surat</th><th>Status</th><th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $p)
                                        <tr>
                                            <td>{{ $p['nama'] }}</td>
                                            <td>{{ $p['ruang'] }}</td>
                                            <td>{{ $p['waktu'] }}</td>
                                            <td><a href="#">surat.pdf</a></td>
                                            <td class="{{ $warna[$p['status']] }}">{{ $p['status'] }}</td>
                                            <td>
                                                @if ($key === 'menunggu')
                                                    <button class="btn btn-primary btn-sm py-0">Setujui</button>
                                                    <button class="btn btn-outline-secondary btn-sm py-0">Tolak</button>
                                                @else
                                                    <button class="btn btn-outline-secondary btn-sm py-0" disabled>Selesai</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
