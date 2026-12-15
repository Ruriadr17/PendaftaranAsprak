<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PinTAR')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
@php
    // Peran ditentukan dari URL: /mahasiswa/... atau /admin/...
    $role = request()->segment(1) === 'admin' ? 'admin' : 'mahasiswa';
    $menu = $role === 'admin'
        ? ['beranda' => 'Beranda', 'ketersediaan' => 'Ketersediaan', 'persetujuan' => 'Persetujuan']
        : ['beranda' => 'Beranda', 'ketersediaan' => 'Ketersediaan', 'ajukan' => 'Ajukan'];
@endphp

<nav class="navbar navbar-expand navbar-pintar py-2">
    <div class="container" style="max-width:960px">
        <a class="navbar-brand text-white fw-bold fs-6" href="{{ route($role . '.beranda') }}">PinTAR</a>
        <ul class="navbar-nav ms-auto gap-1 align-items-center">
            @foreach ($menu as $key => $label)
                <li class="nav-item">
                    <a class="nav-link px-3 py-1 {{ request()->routeIs($role . '.' . $key) ? 'active' : '' }}"
                       href="{{ route($role . '.' . $key) }}">{{ $label }}</a>
                </li>
            @endforeach
            <li class="nav-item">
                <a class="nav-link px-3 py-1" href="{{ route('login') }}">Keluar</a>
            </li>
        </ul>
    </div>
</nav>

<main class="container py-4" style="max-width:960px">
    @yield('content')
</main>
</body>
</html>
