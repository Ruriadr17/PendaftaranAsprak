@extends('layouts.app')
@section('content')
<h2 class="mb-3">Status lamaran</h2>

@forelse ($lamaran as $a)
  <div class="card mb-3 card-status {{ $a->status_warna }}">
    <div class="card-body">
      <div class="d-flex align-items-center gap-2 mb-1">
        <strong>{{ $a->lowongan->matkul }} ({{ $a->lowongan->dosen->name }})</strong>
        <span class="badge text-bg-{{ $a->status_warna }}">{{ $a->status_label }}</span>
      </div>

      @switch($a->status)
        @case('diajukan')
          <p class="mb-0">Berkas Anda sedang diperiksa lab.</p>
          @break

        @case('revisi')
          <p class="mb-3">Catatan lab: {{ $a->catatan_revisi }}</p>
          <a href="{{ route('mahasiswa.lamaran.edit', $a) }}" class="btn btn-primary btn-sm">Perbaiki berkas</a>
          @break

        @case('diteruskan')
          <p class="mb-3">Berkas lolos. Ikuti seleksi di grup, termasuk praktik mengajar dengan dosen. Hasilnya diumumkan dosen.</p>
          @if ($a->lowongan->wa_seleksi_link)
            <a href="{{ $a->lowongan->wa_seleksi_link }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Gabung grup seleksi</a>
          @endif
          @break

        @case('ditolak')
          <p class="mb-3">Anda belum lolos seleksi, misalnya praktik mengajar dinilai kurang. Link grup asprak tidak diberikan, tapi Anda bisa melamar lowongan lain.</p>
          <a href="{{ route('mahasiswa.lowongan') }}" class="btn btn-primary btn-sm">Lihat lowongan lain</a>
          @break

        @default
          <p class="mb-0">Selamat, Anda diterima jadi asprak {{ $a->lowongan->matkul }}.</p>
      @endswitch

      @if (in_array($a->status, ['diajukan', 'revisi', 'diteruskan']))
        <div class="stepper">
          @foreach ([1 => 'Terkirim', 2 => 'Diperiksa lab', 3 => 'Seleksi dan praktik mengajar', 4 => 'Hasil'] as $no => $label)
            <div class="step {{ $no < $a->tahap ? 'done' : ($no === $a->tahap ? 'current' : '') }}">
              <span class="dot">{{ $no }}</span>
              <div>{{ $label }}</div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
@empty
  <p class="text-muted">Belum ada lamaran. <a href="{{ route('mahasiswa.lowongan') }}">Lihat lowongan</a>.</p>
@endforelse
@endsection
