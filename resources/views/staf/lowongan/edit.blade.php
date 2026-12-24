@extends('layouts.app')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
  <h2 class="mb-3">Ubah lowongan</h2>
  <div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('staf.lowongan.update', $lowongan) }}">
      <input type="hidden" name="_method" value="PUT">
      @include('staf.lowongan._form', ['editing' => $lowongan])
    </form>
  </div></div>
</div></div>
@endsection
