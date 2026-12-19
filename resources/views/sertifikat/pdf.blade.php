<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat {{ $lamaran->nomor_sertifikat }}</title>
    {{-- DomPDF: tanpa flex/grid, pakai table. A4 landscape. --}}
    <style>
        @page { margin: 0; }
        body { margin: 0; font-family: 'DejaVu Sans', sans-serif; color: #16213a; }
        .luar  { margin: 30px; border: 3px solid #1d4ed8; padding: 6px; height: 690px; }
        .dalam { border: 1px solid #1d4ed8; height: 688px; text-align: center; }
        .lab   { margin-top: 62px; font-size: 13pt; letter-spacing: 7px; }
        .judul { margin-top: 16px; font-size: 32pt; font-weight: bold; }
        .kecil { margin-top: 30px; font-size: 12pt; }
        .nama  { margin-top: 10px; font-size: 28pt; font-weight: bold; }
        .isi   { margin: 20px auto 0; width: 70%; font-size: 13pt; line-height: 1.5; }
        .bawah { width: 100%; margin-top: 44px; }
        .bawah td { vertical-align: bottom; }
        .ttd-nama { font-size: 18pt; font-style: italic; }
    </style>
</head>
<body>
<div class="luar">
    <div class="dalam">
        <div class="lab">LABORATORIUM KOMPUTER</div>
        <div class="judul">SERTIFIKAT ASISTEN PRAKTIKUM</div>

        <div class="kecil">Diberikan kepada</div>
        <div class="nama">{{ $lamaran->user->name }}</div>

        <div class="isi">
            atas tugasnya sebagai asisten praktikum {{ $lamaran->lowongan->matkul }},
            {{ $periode }}.
        </div>

        <table class="bawah">
            <tr>
                <td style="width: 33%; text-align: left; padding-left: 50px; font-size: 12pt;">
                    Nomor: {{ $lamaran->nomor_sertifikat }}
                </td>
                <td style="width: 34%; text-align: center;">
                    <img src="{{ $qr }}" width="110" height="110" alt="QR verifikasi">
                    <div style="font-size: 8pt; margin-top: 4px;">Pindai untuk memeriksa keaslian</div>
                </td>
                <td style="width: 33%; text-align: center; padding-right: 30px; font-size: 12pt;">
                    @if ($ttd)
                        <img src="{{ $ttd }}" style="height: 70px;" alt="Tanda tangan">
                        <div>{{ $lamaran->lowongan->dosen->name }}</div>
                    @else
                        <div class="ttd-nama">{{ $lamaran->lowongan->dosen->name }}</div>
                    @endif
                    <div>Dosen pengampu</div>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
