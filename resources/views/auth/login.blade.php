@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-5"><div class="col-md-5">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h4 class="mb-3">Asprak Lab</h4>
    <form method="POST" action="{{ route('login') }}">@csrf
      <div class="mb-3">
        <label class="form-label">Email kampus</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@kampus.ac.id"
               class="form-control @error('email') is-invalid @enderror" required autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label">Kata sandi</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Masuk</button>
    </form>
    <p class="mt-3 mb-1">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai mahasiswa</a></p>
    <small class="text-muted">Setelah masuk, Anda diarahkan ke halaman sesuai peran.</small>
  </div></div>
</div></div>
@endsection
