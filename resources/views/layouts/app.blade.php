<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asprak Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: system-ui, -apple-system, sans-serif; }
        .navbar-custom { background-color: #111d30; }
        .nav-link-custom { color: #cbd5e1; text-decoration: none; padding: 6px 14px; border-radius: 6px; font-weight: 500; }
        .nav-link-custom:hover { color: #fff; }
        .nav-link-active { background-color: #fff; color: #111d30 !important; }
        .card-table { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px; }
        .badge-diperiksa { background-color: #dcfce7; color: #166534; font-weight: 600; padding: 6px 14px; border-radius: 20px; font-size: 0.85rem; }
        .badge-menunggu { background-color: #fef3c7; color: #92400e; font-weight: 600; padding: 6px 14px; border-radius: 20px; font-size: 0.85rem; }
        .btn-primary-custom { background-color: #1d4ed8; color: #fff; border: none; font-weight: 500; padding: 8px 20px; border-radius: 6px; }
        .btn-outline-custom { border: 1.5px solid #1d4ed8; color: #1d4ed8; background: transparent; font-weight: 500; padding: 7px 18px; border-radius: 6px; }
        .ttd-box { border: 1.5px dashed #1d4ed8; background: #fff; border-radius: 8px; padding: 16px 32px; text-align: center; }
    </style>
</head>
<body>
    @yield('navbar')
    <div class="container py-4">
        @yield('content')
    </div>
</body>
</html>
