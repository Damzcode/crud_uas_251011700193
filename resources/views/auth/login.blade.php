<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Klinik Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #0ea5e9, #6366f1); }
        .login-card { max-width: 850px; border: 0; border-radius: 24px; overflow: hidden; }
        .panel-kiri { background: linear-gradient(160deg, #1e3a8a, #4f46e5); }
        .form-control, .input-group-text, .btn { padding-top: .7rem; padding-bottom: .7rem; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

<div class="card login-card shadow-lg w-100">
    <div class="row g-0">
        <div class="col-md-5 panel-kiri text-white d-none d-md-flex flex-column justify-content-center text-center p-4">
            <i class="bi bi-heart-pulse-fill display-1"></i>
            <h3 class="fw-bold mt-3">Klinik Sehat</h3>
            <p class="text-white-50">Sistem Informasi Rekam Medis Pasien</p>
            <ul class="list-unstyled text-start mx-auto mt-3">
                <li class="mb-2"><i class="bi bi-check-circle me-2"></i>Kelola data pasien</li>
                <li class="mb-2"><i class="bi bi-check-circle me-2"></i>Pencarian cepat</li>
                <li><i class="bi bi-check-circle me-2"></i>Laporan PDF</li>
            </ul>
        </div>

        <div class="col-md-7 p-4 p-md-5 bg-white">
            <h3 class="fw-bold">Selamat Datang</h3>
            <p class="text-secondary mb-4">Silakan login untuk mengelola data.</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <label for="username" class="form-label">Username</label>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input id="username" name="username" value="{{ old('username') }}" class="form-control"
                           placeholder="Masukkan username" autocomplete="username" required autofocus>
                </div>

                <label for="password" class="form-label">Password</label>
                <div class="input-group mb-4">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input id="password" type="password" name="password" class="form-control"
                           placeholder="Masukkan password" autocomplete="current-password" required>
                    <button type="button" id="lihat" class="btn btn-outline-secondary" aria-label="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <button class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Kembali ke beranda
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    const input = document.getElementById('password');
    const tombol = document.getElementById('lihat');

    tombol.addEventListener('click', () => {
        const sembunyi = input.type === 'password';
        input.type = sembunyi ? 'text' : 'password';
        tombol.innerHTML = sembunyi ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
</script>
</body>
</html>