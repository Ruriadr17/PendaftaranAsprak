{{-- Mahasiswa: menu Sertifikat. Sesuai mockup "Sertifikat saya". --}}
@extends('layouts.app')

@section('content')
<h1 class="h2 fw-bold mb-4">Sertifikat saya</h1>

@if ($terbaru)
    <div class="card shadow-sm mb-4" style="border-left: 5px solid #198754;">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <strong>Sertifikat {{ $terbaru->lowongan->matkul }} sudah terbit.</strong>
                Nomor {{ $terbaru->nomor_sertifikat }}
            </div>
            <a href="{{ route('sertifikat.unduh', $terbaru) }}" class="btn btn-primary">
                Unduh sertifikat (PDF)
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Praktikum</th>
                        <th>Periode tugas</th>
                        <th>Nomor</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftar as $item)
                        <tr>
                            <td>{{ $item->lowongan->matkul }} ({{ $item->lowongan->dosen->name }})</td>
                            <td>{{ $service->periodeSingkat($item) }}</td>
                            <td>{{ $item->nomor_sertifikat }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('sertifikat.lihat', $item) }}" target="_blank" rel="noopener"
                                   class="btn btn-outline-primary btn-sm">Lihat</a>
                                <a href="{{ route('sertifikat.unduh', $item) }}"
                                   class="btn btn-primary btn-sm">Unduh PDF</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-body-secondary">Keaslian sertifikat bisa dicek lewat QR di PDF, tanpa perlu login.</p>
@else
    <div class="alert alert-secondary">Belum ada sertifikat yang terbit.</div>
@endif
@endsection
