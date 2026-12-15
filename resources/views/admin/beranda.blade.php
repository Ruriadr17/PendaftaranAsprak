@extends('layouts.app')
@section('title', 'Beranda Admin')

@php
    // Data contoh, nanti diganti dari database
    $pengajuan = [
        ['nama' => 'Rudi',   'ruang' => 'Lab Komputer 3',  'waktu' => '17 Des, 09:00-12:00'],
        ['nama' => 'Dinda',  'ruang' => 'Aula B',          'waktu' => '16 Des, 08:00-10:00'],
        ['nama' => 'Halida', 'ruang' => 'Proyektor Epson', 'waktu' => '18 Des, 13:00-16:00'],
    ];
@endphp

@section('content')
    <h4 class="fw-bold mb-1">Halo, Admin</h4>
    <p class="small text-muted mb-3">Pengajuan yang menunggu persetujuan Anda.</p>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Pengajuan terbaru</h6>
            @foreach ($pengajuan as $p)
                <div class="d-flex align-items-center justify-content-between py-2 {{ $loop->last ? '' : 'border-bottom' }}">
                    <div class="w-50">
                        <div class="fw-semibold small">{{ $p['nama'] }}</div>
                        <div class="text-muted" style="font-size:.72rem">{{ $p['ruang'] }}, {{ $p['waktu'] }}</div>
                    </div>
                    <span class="small text-warning-emphasis">Menunggu</span>
                    <a href="{{ route('admin.persetujuan') }}" class="btn btn-primary btn-sm">Tinjau</a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
