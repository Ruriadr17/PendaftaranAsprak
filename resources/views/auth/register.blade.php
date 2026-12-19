@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-4"><div class="col-md-5">
  <h3 class="mb-3">Daftar akun mahasiswa</h3>
  <div class="card shadow-sm"><div class="card-body p-4">
    <form method="POST" action="{{ route('register') }}">@csrf
      @foreach ([['name','Nama lengkap','text'],['nim_nip','NIM','text'],['email','Email kampus','email']] as [$f,$l,$t])
        <div class="mb-3">
          <label class="form-label">{{ $l }}</label>
          <input type="{{ $t }}" name="{{ $f }}" value="{{ old($f) }}"
                 class="form-control @error($f) is-invalid @enderror" required>
          @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      @endforeach
      <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan_id" class="form-select @error('jurusan_id') is-invalid @enderror" required>
          @foreach ($jurusan as $j)
            <option value="{{ $j->id }}" @selected(old('jurusan_id') == $j->id)>{{ $j->nama }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Kata sandi</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label">Ulangi kata sandi</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Buat akun</button>
    </form>
    <small class="text-muted d-block mt-3">Akun dosen dan staf lab dibuat oleh admin, bukan lewat halaman ini.</small>
  </div></div>
</div></div>
@endsection
