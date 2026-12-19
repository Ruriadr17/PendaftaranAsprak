<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Asprak Lab</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
@auth
<nav class="navbar navbar-expand navbar-dark navbar-asprak mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">Asprak Lab · {{ auth()->user()->roleLabel() }}</span>
        <ul class="navbar-nav ms-auto align-items-center gap-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
            </li>
            @if (auth()->user()->role === 'admin_lab')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('staf.lowongan.*') ? 'active' : '' }}" href="{{ route('staf.lowongan.index') }}">Lowongan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('staf.berkas.*') ? 'active' : '' }}" href="{{ route('staf.berkas.index') }}">Berkas</a>
                </li>
            @elseif (auth()->user()->role === 'dosen')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dosen.seleksi.*') ? 'active' : '' }}" href="{{ route('dosen.seleksi.index') }}">Seleksi</a>
                </li>
            @elseif (auth()->user()->role === 'mahasiswa')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mahasiswa.lowongan') ? 'active' : '' }}" href="{{ route('mahasiswa.lowongan') }}">Lowongan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mahasiswa.status') ? 'active' : '' }}" href="{{ route('mahasiswa.status') }}">Status</a>
                </li>
                {{-- Fitur 4: menu Sertifikat, muncul hanya kalau sudah ada sertifikat --}}
                @if (auth()->user()->applications()->where('status', 'sertifikat')->exists())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('sertifikat.*') ? 'active' : '' }}" href="{{ route('sertifikat.index') }}">Sertifikat</a>
                    </li>
                @endif
            @endif
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="nav-link btn btn-link">Keluar</button>
                </form>
            </li>
        </ul>
    </div>
</nav>
@endauth

<main class="container pb-5">
    @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    {{-- Fitur 4: pesan gagal (misalnya "Tandai selesai" belum memenuhi syarat) --}}
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
