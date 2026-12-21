{{--
    Dipakai di kolom "Tugas" tabel Honor dan BAP (halaman staf lab, milik Orang 3).
    Cara pakai di barisnya:  @include('sertifikat._tombol-selesai', ['application' => $row])
    Sesuai mockup: tombol "Tandai selesai" hanya muncul bila syarat terpenuhi,
    selain itu tampil teks status ("Berjalan").
--}}
@php
    $alasan = app(\App\Services\SertifikatService::class)->alasanBelumBisa($application);
@endphp

@if ($application->status === 'sertifikat')
    <span class="text-success">Sertifikat terbit</span>
@elseif (is_null($alasan))
    <form method="POST" action="{{ route('staf.selesai', $application) }}"
          onsubmit="return confirm({{ \Illuminate\Support\Js::from('Tandai selesai dan terbitkan sertifikat untuk '.$application->user->name.'?') }})">
        @csrf
        <button type="submit" class="btn btn-outline-primary btn-sm">Tandai selesai</button>
    </form>
@else
    <span title="{{ $alasan }}">{{ ucfirst($application->status) }}</span>
@endif
