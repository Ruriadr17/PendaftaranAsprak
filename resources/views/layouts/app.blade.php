
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asprak Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .navbar-custom {
            background-color: #111d30;
        }

        .nav-link-custom {
            color: #cbd5e1;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 500;
            display: inline-block;
        }

        .nav-link-custom:hover {
            color: #fff;
        }

        .nav-link-active {
            background-color: #fff;
            color: #111d30 !important;
        }

        .card-table {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
        }

        .badge-diperiksa {
            background-color: #dcfce7;
            color: #166534;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .badge-menunggu {
            background-color: #fef3c7;
            color: #92400e;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .btn-primary-custom {
            background-color: #1d4ed8;
            color: #fff;
            border: none;
            font-weight: 500;
            padding: 8px 20px;
            border-radius: 6px;
        }

        .btn-outline-custom {
            border: 1.5px solid #1d4ed8;
            color: #1d4ed8;
            background: transparent;
            font-weight: 500;
            padding: 7px 18px;
            border-radius: 6px;
        }

        .ttd-box {
            border: 1.5px dashed #1d4ed8;
            background: #fff;
            border-radius: 8px;
            padding: 16px 32px;
            text-align: center;
        }
    </style>
</head>

<body>

    @auth
        <nav class="navbar navbar-expand navbar-dark navbar-custom mb-4">
            <div class="container">

                <span class="navbar-brand fw-bold">
                    Asprak Lab · {{ auth()->user()->roleLabel() }}
                </span>

                <ul class="navbar-nav ms-auto align-items-center gap-2">

                    {{-- Beranda untuk semua role --}}
                    <li class="nav-item">
                        <a class="nav-link-custom {{ request()->routeIs('beranda') ? 'nav-link-active' : '' }}"
                           href="{{ route('beranda') }}">
                            Beranda
                        </a>
                    </li>

                    {{-- ADMIN LAB / STAF --}}
                    @if (auth()->user()->role === 'admin_lab')

                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->routeIs('staf.lowongan.*') ? 'nav-link-active' : '' }}"
                               href="{{ route('staf.lowongan.index') }}">
                                Lowongan
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->routeIs('staf.berkas.*') ? 'nav-link-active' : '' }}"
                               href="{{ route('staf.berkas.index') }}">
                                Berkas
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->routeIs('staf.honor.*') ? 'nav-link-active' : '' }}"
                               href="{{ route('staf.honor.index') }}">
                                Honor
                            </a>
                        </li>

                    {{-- MAHASISWA / ASPRAK --}}
                    @elseif (auth()->user()->role === 'mahasiswa')

                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->routeIs('mahasiswa.lowongan') ? 'nav-link-active' : '' }}"
                               href="{{ route('mahasiswa.lowongan') }}">
                                Lowongan
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->routeIs('mahasiswa.status') ? 'nav-link-active' : '' }}"
                               href="{{ route('mahasiswa.status') }}">
                                Status
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->routeIs('mahasiswa.bap.*') ? 'nav-link-active' : '' }}"
                               href="{{ route('mahasiswa.bap.index') }}">
                                BAP
                            </a>
                        </li>

                    {{-- DOSEN --}}
                    @elseif (auth()->user()->role === 'dosen')

                        <li class="nav-item">
                            <a class="nav-link-custom {{ request()->routeIs('dosen.rekap.*') ? 'nav-link-active' : '' }}"
                               href="{{ route('dosen.rekap.index') }}">
                                Rekap
                            </a>
                        </li>

                    @endif

                    {{-- KELUAR UNTUK SEMUA ROLE --}}
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="nav-link-custom btn btn-link border-0">
                                Keluar
                            </button>
                        </form>
                    </li>

                </ul>
            </div>
        </nav>
    @endauth

    <div class="container py-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
