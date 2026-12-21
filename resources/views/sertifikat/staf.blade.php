{{-- Staf lab: menu Sertifikat. Tempat tombol "Tandai selesai" (langkah 12). --}}
@extends('layouts.app')

@section('content')
<h2 class="mb-3">Sertifikat asprak</h2>

<div class="card"><div class="card-body">
  <table class="table align-middle mb-0">
    <thead>
      <tr><th>Asprak</th><th>Praktikum</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($daftar as $a)
      <tr>
        <td>{{ $a->user->name }}<div class="small text-muted">{{ $a->user->nim_nip }}</div></td>
        <td>{{ $a->lowongan->matkul }}, {{ $a->lowongan->dosen->name }}</td>
        <td>
          @if ($a->status === 'sertifikat')
            <span class="badge text-bg-success">Sertifikat</span>
            <div class="small text-muted">{{ $a->nomor_sertifikat }}</div>
          @elseif (is_null($alasan[$a->id]))
            <span class="badge text-bg-primary">Siap diselesaikan</span>
          @else
            <span class="badge text-bg-warning">Berjalan</span>
            <div class="small text-muted">{{ $alasan[$a->id] }}</div>
          @endif
        </td>
        <td>
          @if ($a->status === 'sertifikat')
            <a href="{{ route('sertifikat.lihat', $a) }}" target="_blank" rel="noopener"
               class="btn btn-outline-primary btn-sm">Lihat sertifikat</a>
          @elseif (is_null($alasan[$a->id]))
            <form method="POST" action="{{ route('staf.selesai', $a) }}"
                  onsubmit="return confirm({{ \Illuminate\Support\Js::from('Tandai selesai dan terbitkan sertifikat untuk '.$a->user->name.'?') }})">
              @csrf
              <button type="submit" class="btn btn-primary btn-sm">Tandai selesai</button>
            </form>
          @else
            <span class="text-muted">-</span>
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="4" class="text-center text-muted">Belum ada asprak yang terdata.</td></tr>
    @endforelse
    </tbody>
  </table>
</div></div>
@endsection
