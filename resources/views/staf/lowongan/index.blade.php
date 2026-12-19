@extends('layouts.app')
@section('content')
<h2 class="mb-3">Kelola lowongan</h2>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card shadow-sm"><div class="card-body">
      <table class="table align-middle mb-0">
        <thead><tr><th>Matkul</th><th>Dosen</th><th>Kuota</th><th>Tutup</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($lowongan as $l)
          <tr>
            <td>{{ $l->matkul }}</td>
            <td>{{ $l->dosen->name }}</td>
            <td>{{ $l->kuota }}</td>
            <td>{{ $l->tutup_pada->translatedFormat('j M') }}</td>
            <td><span class="badge {{ $l->is_dibuka ? 'bg-success' : 'bg-secondary' }}">{{ $l->is_dibuka ? 'Dibuka' : 'Ditutup' }}</span></td>
            <td class="d-flex gap-1">
              <a href="{{ route('staf.lowongan.edit', $l) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
              @if ($l->is_dibuka)
                <form method="POST" action="{{ route('staf.lowongan.tutup', $l) }}">@csrf @method('PATCH')
                  <button class="btn btn-sm btn-outline-primary">Tutup</button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-muted text-center">Belum ada lowongan.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card shadow-sm"><div class="card-body">
      <h5 class="mb-3">Buat lowongan baru</h5>
      <form method="POST" action="{{ route('staf.lowongan.store') }}">
        @include('staf.lowongan._form')
      </form>
    </div></div>
  </div>
</div>
@endsection
