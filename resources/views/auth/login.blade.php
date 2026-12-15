<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - PinTAR</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
<div class="login-wrap">
    <div class="card login-card shadow-sm border-0">
        <form class="card-body p-4" method="POST" action="{{ route('masuk') }}">
            @csrf
            <h5 class="fw-bold mb-3">Masuk ke PinTAR</h5>

            <div class="mb-2">
                <label class="form-label small mb-1" for="email">Email kampus</label>
                <input id="email" type="text" name="email" class="form-control form-control-sm"
                       placeholder="nama@kampus.ac.id">
            </div>
            <div class="mb-3">
                <label class="form-label small mb-1" for="password">Kata sandi</label>
                <input id="password" type="password" name="password" class="form-control form-control-sm">
            </div>

            <button class="btn btn-primary btn-sm w-100 mb-3">Masuk</button>
            <p class="text-muted mb-0" style="font-size:.72rem">
                Selamat Datang.
            </p>
        </form>
    </div>
</div>
</body>
</html>
