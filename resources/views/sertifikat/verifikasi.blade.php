<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Sertifikat</title>
    {{-- Halaman publik (tanpa login, tanpa navbar). Bila Bootstrap sudah lewat Vite,
         ganti baris link di bawah dengan @vite([...]) sesuai file aset proyek. --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body style="background:#f4f6fa;">
<div class="container py-5" style="max-width: 560px;">
    <h1 class="h4 fw-bold mb-4">Asprak Lab</h1>

    <div class="card shadow-sm" style="border-left: 5px solid #198754;">
        <div class="card-body">
            <h2 class="h5 text-success fw-bold">Sertifikat asli</h2>
            <p class="text-body-secondary">Data di bawah cocok dengan catatan laboratorium.</p>

            <table class="table mb-0">
                <tr><th style="width: 40%;">Nomor</th><td>{{ $lamaran->nomor_sertifikat }}</td></tr>
                <tr><th>Nama</th><td>{{ $lamaran->user->name }}</td></tr>
                <tr><th>NIM</th><td>{{ $lamaran->user->nim_nip }}</td></tr>
                <tr><th>Praktikum</th><td>{{ $lamaran->lowongan->matkul }}</td></tr>
                <tr><th>Periode tugas</th><td>{{ $periode }}</td></tr>
                <tr><th>Dosen pengampu</th><td>{{ $lamaran->lowongan->dosen->name }}</td></tr>
            </table>
        </div>
    </div>
</div>
</body>
</html>
