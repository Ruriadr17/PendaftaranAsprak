@extends('layouts.app')
@section('content')
@if (session('error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
<h2 class="mb-1">Seleksi: {{ $lowongan->matkul }}</h2>
<p class="text-muted">
  <strong>Diterima {{ $terisi }} dari {{ $lowongan->kuota }} kuota</strong>
  · Seleksi dilakukan lewat grup seleksi dan praktik mengajar.
</p>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th>Pelamar</th>
          <th>IPK</th>
          <th>Praktik mengajar</th>
          <th>Berkas</th>
          <th>Keputusan</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pelamar as $p)
          <tr>
            <td>{{ $p->user->name }}</td>
            <td>{{ number_format($p->ipk, 2, ',', '.') }}</td>

            <td>
              @if ($p->status !== 'diteruskan')
                @if ($p->praktik_mengajar)
                  <span class="badge {{ $p->praktik_mengajar === 'lulus' ? 'text-bg-success' : 'text-bg-danger' }}">
                    {{ ucfirst($p->praktik_mengajar) }}
                  </span>
                @else
                  <span class="text-muted">-</span>
                @endif
              @else
                <form method="POST" action="{{ route('dosen.seleksi.nilai', $p) }}">
                  @csrf @method('PATCH')
                  <select name="praktik_mengajar" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="" disabled @selected(!$p->praktik_mengajar)>Belum dinilai</option>
                    <option value="lulus" @selected($p->praktik_mengajar === 'lulus')>Lulus</option>
                    <option value="kurang" @selected($p->praktik_mengajar === 'kurang')>Kurang</option>
                  </select>
                </form>
              @endif
            </td>

            <td>
              @foreach ($p->documents as $d)
                <a href="{{ route('dosen.seleksi.dokumen', $d) }}" target="_blank">{{ strtoupper($d->jenis) }}</a>@if (!$loop->last) · @endif
              @endforeach
            </td>

            <td>
              @if ($p->status === 'diteruskan')
                <form method="POST" action="{{ route('dosen.seleksi.keputusan', $p) }}" class="d-flex gap-2">
                  @csrf @method('PATCH')
                  <button name="keputusan" value="terima" class="btn btn-primary btn-sm">Terima</button>
                  <button name="keputusan" value="tolak" class="btn btn-outline-primary btn-sm">Tolak</button>
                </form>
              @elseif ($p->status === 'ditolak')
                <span class="badge text-bg-danger">Ditolak</span>
              @else
                <span class="badge text-bg-success">Diterima</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-muted text-center">Belum ada pelamar yang diteruskan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<form method="POST" action="{{ route('dosen.seleksi.link', $lowongan) }}">
  @csrf @method('PATCH')
  <label class="form-label">Link grup asprak (hanya dikirim ke yang diterima)</label>
  <div class="d-flex gap-2">
    <input type="url" name="wa_asprak_link"
           class="form-control @error('wa_asprak_link') is-invalid @enderror"
           value="{{ old('wa_asprak_link', $lowongan->wa_asprak_link) }}"
           placeholder="https://chat.whatsapp.com/...">
    <button class="btn btn-primary text-nowrap">Simpan hasil seleksi</button>
  </div>
  @error('wa_asprak_link') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
</form>
@endsection
