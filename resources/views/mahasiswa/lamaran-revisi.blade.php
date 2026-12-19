@extends('layouts.app')
@section('content')
<h2 class="mb-3">Perbaiki berkas: {{ $application->lowongan->matkul }} ({{ $application->lowongan->dosen->name }})</h2>

<div class="alert alert-warning">
  <strong>Catatan lab:</strong> {{ $application->catatan_revisi }}
</div>

<div class="card"><div class="card-body p-4">
  <form method="POST" action="{{ route('mahasiswa.lamaran.update', $application) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">IPK</label>
        <input type="number" step="0.01" min="0" max="4" name="ipk"
               value="{{ old('ipk', $application->ipk) }}"
               class="form-control @error('ipk') is-invalid @enderror" required>
        @error('ipk')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label">Nilai {{ $application->lowongan->matkul }}</label>
        <select name="nilai_matkul" class="form-select" required>
          @foreach (['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'] as $n)
            <option value="{{ $n }}" @selected(old('nilai_matkul', $application->nilai_matkul) === $n)>{{ $n }}</option>
          @endforeach
        </select>
      </div>
      <div class="w-100 m-0"></div>
      <div class="col-md-4">
        <label class="form-label">CV (PDF)</label>
        <input type="file" name="cv" accept=".pdf" class="form-control @error('cv') is-invalid @enderror">
        @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Kosongkan jika tidak diganti.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Transkrip nilai (PDF)</label>
        <input type="file" name="transkrip" accept=".pdf" class="form-control @error('transkrip') is-invalid @enderror">
        @error('transkrip')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Kosongkan jika tidak diganti.</div>
      </div>
    </div>
    <div class="mt-3 d-flex align-items-center gap-3">
      <button class="btn btn-primary">Kirim ulang</button>
      <a href="{{ route('mahasiswa.status') }}">Batal</a>
    </div>
  </form>
</div></div>
@endsection
