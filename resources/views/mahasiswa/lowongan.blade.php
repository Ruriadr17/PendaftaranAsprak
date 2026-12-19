@extends('layouts.app')
@section('content')
<h2 class="mb-3">Lowongan asprak</h2>
<form method="GET" class="row g-2 mb-4">
  <div class="col-md-3">
    <label class="form-label">Jurusan</label>
    <select name="jurusan_id" class="form-select" onchange="this.form.submit()">
      @foreach ($jurusan as $j)
        <option value="{{ $j->id }}" @selected($jurusanId == $j->id)>{{ $j->nama }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-9">
    <label class="form-label">Cari matkul</label>
    <input name="q" value="{{ request('q') }}" class="form-control">
  </div>
</form>

<div class="row g-3">
  @forelse ($lowongan as $l)
    <div class="col-md-4"><div class="card shadow-sm h-100"><div class="card-body">
      <h5>{{ $l->matkul }}</h5>
      <p class="mb-1">{{ $l->dosen->name }} · Kuota {{ $l->kuota }}</p>
      <p class="text-muted">Tutup {{ $l->tutup_pada->translatedFormat('j M') }}</p>
      <a href="{{ route('mahasiswa.lamaran.create', $l) }}" class="btn btn-primary">Daftar</a>
    </div></div></div>
  @empty
    <p class="text-muted">Belum ada lowongan dibuka untuk jurusan ini.</p>
  @endforelse
</div>
@endsection
