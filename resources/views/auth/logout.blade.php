<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Admin - Data Produk UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #faf3e6;
            background-image: linear-gradient(rgba(255, 248, 235, 0.35), rgba(255, 248, 235, 0.42)), url("{{ asset('images/bg-auth.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #000000;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(2px);
            color: #000000;
        }
        .auth-card a {
            color: #000000 !important;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 auth-card text-center">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-dark mb-2">Konfirmasi Logout</h4>
                    <p class="text-dark small mb-4">Apakah Anda yakin ingin keluar dari sesi admin?</p>

                    <form method="POST" action="{{ route('logout') }}" class="d-grid gap-2">
                        @csrf
                        <button type="submit" class="btn btn-danger">Ya, Logout Sekarang</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-outline-dark">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>