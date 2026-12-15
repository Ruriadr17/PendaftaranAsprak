@extends('layouts.app')
@section('title', 'Ketersediaan')

@php
    $role = request()->segment(1) === 'admin' ? 'admin' : 'mahasiswa';

    // Data contoh, nanti diganti dari database
    $ruang = ['Lab Komputer 2', 'Lab Komputer 3', 'Aula B', 'Proyektor Epson'];
    $hari  = [['Sen', 14], ['Sel', 15], ['Rab', 16], ['Kam', 17], ['Jum', 18]];
    $jadwal = [
        ['hari' => 0, 'mulai' => 9,  'selesai' => 11, 'judul' => 'Kuliah Basis Data',  'status' => 'disetujui'],
        ['hari' => 1, 'mulai' => 10, 'selesai' => 13, 'judul' => 'Praktikum Jaringan', 'status' => 'disetujui'],
        ['hari' => 2, 'mulai' => 8,  'selesai' => 10, 'judul' => 'Seminar Proposal',   'status' => 'menunggu'],
        ['hari' => 4, 'mulai' => 13, 'selesai' => 15, 'judul' => 'Rapat Himpunan',     'status' => 'disetujui'],
    ];
    $tinggiJam = 48; 
@endphp

@section('content')
    <h4 class="fw-bold mb-3">Cek ketersediaan</h4>

    <div class="row g-3">
        {{-- Filter --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <label class="form-label small mb-1">Ruang atau alat</label>
                    <select class="form-select form-select-sm mb-2">
                        @foreach ($ruang as $r)
                            <option>{{ $r }}</option>
                        @endforeach
                    </select>

                    <label class="form-label small mb-1">Tanggal</label>
                    <input type="date" class="form-control form-control-sm mb-3" value="2026-12-17">

                    @if ($role === 'mahasiswa')
                        <a href="{{ route('mahasiswa.ajukan') }}" class="btn btn-primary btn-sm w-100 mb-3">Ajukan peminjaman</a>
                    @endif

                    <div class="small">
                        <span class="badge rounded-1 me-1" style="background:#dbe6ff">&nbsp;</span>Biru: dipinjam
                    </div>
                    <div class="small mt-1">
                        <span class="badge rounded-1 me-1" style="background:#fdecc8">&nbsp;</span>Kuning: menunggu
                    </div>
                </div>
            </div>
        </div>

        {{-- Kalender mingguan --}}
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-2 overflow-x-auto">
                    <div class="cal">
                        <div class="cal-head"></div>
                        @foreach ($hari as [$nama, $tgl])
                            <div class="cal-head">{{ $nama }}<small>{{ $tgl }}</small></div>
                        @endforeach

                        <div class="cal-hours">
                            @for ($j = 8; $j <= 17; $j++)
                                <div>{{ sprintf('%02d:00', $j) }}</div>
                            @endfor
                        </div>

                        @foreach ($hari as $i => $h)
                            <div class="cal-col" style="height:{{ 10 * $tinggiJam }}px">
                                @foreach ($jadwal as $e)
                                    @if ($e['hari'] === $i)
                                        <div class="cal-ev {{ $e['status'] }}"
                                             style="top:{{ ($e['mulai'] - 8) * $tinggiJam + 2 }}px;
                                                    height:{{ ($e['selesai'] - $e['mulai']) * $tinggiJam - 4 }}px">
                                            {{ $e['judul'] }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
