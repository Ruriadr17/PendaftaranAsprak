@extends('layouts.app')
@section('content')
<h2 class="mb-3">Berkas pelamar</h2>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-3">
    <label class="form-label">Jurusan</label>
    <select name="jurusan_id" class="form-select" onchange="this.form.submit()">
      <option value="">Semua</option>
      @foreach ($jurusan as $j)
        <option value="{{ $j->id }}" @selected(request('jurusan_id') == $j->id)>{{ $j->nama }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" onchange="this.form.submit()">
      <option value="">Semua</option>
      {{-- Fitur 4: tambah opsi 'sertifikat' --}}
      @foreach (['diajukan' => 'Diajukan', 'revisi' => 'Revisi', 'diteruskan' => 'Diteruskan', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'sertifikat' => 'Sertifikat'] as $v => $label)
        <option value="{{ $v }}" @selected(request('status') === $v)>{{ $label }}</option>
      @endforeach
    </select>
  </div>
</form>

@if ($errors->any())
  <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card"><div class="card-body">
  <table class="table align-middle mb-0">
    <thead>
      <tr><th>Pelamar</th><th>Lowongan</th><th>IPK</th><th>Berkas</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($lamaran as $a)
      @php
        $badge = match ($a->status) {
            'diajukan'   => 'warning',
            'revisi'     => 'danger',
            'diteruskan' => 'primary',
            'ditolak'    => 'secondary',
            default      => 'success',
        };
      @endphp
      <tr>
        <td>{{ $a->user->name }}<div class="small text-muted">{{ $a->user->nim_nip }}</div></td>
        <td>{{ $a->lowongan->matkul }}, {{ $a->lowongan->dosen->name }}</td>
        <td>{{ number_format($a->ipk, 2, ',', '') }}<div class="small text-muted">Nilai {{ $a->nilai_matkul }}</div></td>
        <td>
          @foreach (['cv' => 'CV', 'transkrip' => 'Transkrip'] as $jenis => $label)
            @if ($doc = $a->dokumen($jenis))
              <a href="{{ route('staf.berkas.unduh', $doc) }}" target="_blank">{{ $label }}</a>@if (!$loop->last) · @endif
            @endif
          @endforeach
        </td>
        <td><span class="badge text-bg-{{ $badge }}">{{ ucfirst($a->status) }}</span></td>
        <td style="min-width: 340px">
          @if ($a->status === 'diajukan')
            <div class="d-flex gap-2 align-items-start">
              <details>
                <summary class="btn btn-primary btn-sm">Teruskan ke dosen</summary>
                <form method="POST" action="{{ route('staf.berkas.teruskan', $a) }}" class="mt-2" style="width: 260px">
                  @csrf @method('PATCH')
                  <input type="url" name="wa_seleksi_link" required class="form-control form-control-sm mb-2"
                         placeholder="https://chat.whatsapp.com/..."
                         value="{{ $a->lowongan->wa_seleksi_link }}">
                  <button class="btn btn-primary btn-sm">Kirim</button>
                </form>
              </details>
              <details>
                <summary class="btn btn-outline-primary btn-sm">Minta revisi</summary>
                <form method="POST" action="{{ route('staf.berkas.revisi', $a) }}" class="mt-2" style="width: 260px">
                  @csrf @method('PATCH')
                  <textarea name="catatan_revisi" rows="2" required maxlength="500"
                            class="form-control form-control-sm mb-2" placeholder="Contoh: transkrip buram, mohon unggah ulang."></textarea>
                  <button class="btn btn-outline-primary btn-sm">Kirim catatan</button>
                </form>
              </details>
            </div>
          @elseif ($a->status === 'revisi')
            <span class="text-muted">Menunggu perbaikan</span>
          @elseif ($a->status === 'diteruskan')
            <span class="text-muted">Di dosen</span>
          @elseif ($a->status === 'sertifikat')
            {{-- Fitur 4: staf bisa membuka sertifikat yang sudah terbit --}}
            <a href="{{ route('sertifikat.lihat', $a) }}" target="_blank" rel="noopener"
               class="btn btn-outline-primary btn-sm">Lihat sertifikat</a>
            <span class="small text-muted ms-1">{{ $a->nomor_sertifikat }}</span>
          @else
            <span class="text-muted">-</span>
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted">Belum ada lamaran.</td></tr>
    @endforelse
    </tbody>
  </table>
</div></div>
@endsection

