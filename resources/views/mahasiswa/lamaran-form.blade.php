@extends('layouts.app')
@section('content')
<h2 class="mb-3">Daftar: {{ $lowongan->matkul }} ({{ $lowongan->dosen->name }})</h2>

@if ($lowongan->syarat)
  <div class="alert alert-info">Syarat: {{ $lowongan->syarat }}</div>
@endif

<div class="card"><div class="card-body p-4">
  <form method="POST" action="{{ route('mahasiswa.lamaran.store', $lowongan) }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Nama</label>
        <input class="form-control" value="{{ auth()->user()->name }}" readonly>
      </div>
      <div class="col-md-4">
        <label class="form-label">NIM</label>
        <input class="form-control" value="{{ auth()->user()->nim_nip }}" readonly>
      </div>
      <div class="col-md-4">
        <label class="form-label">IPK</label>
        <input type="number" step="0.01" min="0" max="4" name="ipk" value="{{ old('ipk') }}"
               class="form-control @error('ipk') is-invalid @enderror" required>
        @error('ipk')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Nilai {{ $lowongan->matkul }}</label>
        <select name="nilai_matkul" class="form-select @error('nilai_matkul') is-invalid @enderror" required>
          @foreach (['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'] as $n)
            <option value="{{ $n }}" @selected(old('nilai_matkul') === $n)>{{ $n }}</option>
          @endforeach
        </select>
        @error('nilai_matkul')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">CV (PDF)</label>
        <input type="file" name="cv" accept=".pdf" class="form-control @error('cv') is-invalid @enderror" required>
        @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Transkrip nilai (PDF)</label>
        <input type="file" name="transkrip" accept=".pdf" class="form-control @error('transkrip') is-invalid @enderror" required>
        @error('transkrip')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>
    <div class="mt-3 d-flex align-items-center gap-3">
      <button class="btn btn-primary">Kirim lamaran</button>
      <span>Lamaran diperiksa lab sebelum diteruskan ke dosen.</span>
    </div>
  </form>
</div></div>
@endsection
