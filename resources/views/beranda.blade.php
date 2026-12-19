@extends('layouts.app')
@section('content')
@php $user = auth()->user(); @endphp

<div class="card shadow-sm">
  <div class="card-body p-5">
    <h2 class="mb-1">Hi, {{ $user->roleLabel() }}</h2>
    <p class="text-muted mb-4">{{ $user->name }}</p>

    @if ($user->role === 'admin_lab')
      <a href="{{ route('staf.lowongan.index') }}" class="btn btn-primary">Kelola lowongan</a>
    @elseif ($user->role === 'mahasiswa')
      <a href="{{ route('mahasiswa.lowongan') }}" class="btn btn-primary">Lihat lowongan</a>
    @elseif ($user->role === 'dosen')
      <a href="{{ route('dosen.seleksi.index') }}" class="btn btn-primary">Seleksi asprak</a>
    @endif
  </div>
</div>
@endsection
