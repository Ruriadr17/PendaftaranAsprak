@php $l = $editing ?? null; @endphp
@csrf
@if ($l) @method('PUT') @endif

<div class="mb-3">
  <label class="form-label">Matkul</label>
  <input name="matkul" value="{{ old('matkul', $l?->matkul) }}" class="form-control @error('matkul') is-invalid @enderror" required>
  @error('matkul')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
  <label class="form-label">Dosen pengampu</label>
  <select name="dosen_id" class="form-select" required>
    @foreach ($dosen as $d)
      <option value="{{ $d->id }}" @selected(old('dosen_id', $l?->dosen_id) == $d->id)>{{ $d->name }}</option>
    @endforeach
  </select>
</div>
<div class="row">
  <div class="col-8 mb-3">
    <label class="form-label">Jurusan</label>
    <select name="jurusan_id" class="form-select" required>
      @foreach ($jurusan as $j)
        <option value="{{ $j->id }}" @selected(old('jurusan_id', $l?->jurusan_id) == $j->id)>{{ $j->nama }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-4 mb-3">
    <label class="form-label">Kuota</label>
    <input type="number" min="1" name="kuota" value="{{ old('kuota', $l?->kuota ?? 2) }}" class="form-control" required>
  </div>
</div>
<div class="mb-3">
  <label class="form-label">Tanggal tutup</label>
  <input type="date" name="tutup_pada" value="{{ old('tutup_pada', $l?->tutup_pada?->format('Y-m-d')) }}"
         class="form-control @error('tutup_pada') is-invalid @enderror" required>
  @error('tutup_pada')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
  <label class="form-label">Syarat</label>
  <textarea name="syarat" rows="3" class="form-control">{{ old('syarat', $l?->syarat) }}</textarea>
</div>
<button class="btn btn-primary">Simpan lowongan</button>
