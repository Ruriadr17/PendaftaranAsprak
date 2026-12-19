@extends('layouts.app')
@section('content')
<h2 class="mb-3">Seleksi asprak</h2>

@forelse ($lowongan as $l)
  <div class="card shadow-sm mb-2">
    <div class="card-body d-flex justify-content-between align-items-center">
      <div>
        <strong>{{ $l->matkul }}</strong>
        <div class="text-muted">Diterima {{ $l->terisi }} dari {{ $l->kuota }} kuota</div>
      </div>
      <a href="{{ route('dosen.seleksi.show', $l) }}" class="btn btn-primary">Buka</a>
    </div>
  </div>
@empty
  <p class="text-muted">Belum ada lowongan atas nama Anda.</p>
@endforelse
@endsection
