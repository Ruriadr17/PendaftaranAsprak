<!DOCTYPE html>
<html>
<head><title>Rekap BAP Bulanan</title></head>
<body style="font-family: sans-serif;">
    <h2>Rekap Honor & BAP Bulan {{ $rekap->bulan }} {{ $rekap->tahun }}</h2>
    <p><strong>Nama Asprak:</strong> {{ $rekap->user->name }}</p>
    <p><strong>Total Jam:</strong> {{ $rekap->total_jam }} jam</p>
    <p><strong>Tarif per Jam:</strong> Rp{{ number_format($rekap->tarif_per_jam, 0, ',', '.') }}</p>
    <p><strong>Total Honor:</strong> Rp{{ number_format($rekap->total_honor, 0, ',', '.') }}</p>
    <br><br>
    <p>Mengetahui,</p>
    <p><em>{{ $rekap->ttd_dosen ?? 'Belum ditandatangani' }}</em></p>
</body>
</html>
