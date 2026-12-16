<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Data Produk UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #faf3e6;
            background-image: linear-gradient(rgba(255, 248, 235, 0.35), rgba(255, 248, 235, 0.42)), url("{{ asset('images/bg-auth.jfif') }}");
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
            <div class="card shadow-sm border-0 rounded-3 auth-card">
                <div class="card-body p-4">
                    <h4 class="mb-1 text-center text-dark fw-bold">Login Admin</h4>
                    <p class="text-center text-dark small mb-4">Sistem Manajemen Produk UMKM</p>

                    @if (session('success'))
                        <div class="alert alert-success text-dark">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger text-dark">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label text-dark">Username</label>
                            <input type="text" name="username" id="username" value="{{ old('username') }}" class="form-control" placeholder="Masukkan username" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label text-dark">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                                <button type="button" id="toggle-password" class="btn btn-outline-dark">Lihat</button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Login</button>
                    </form>

                    <div class="mt-3 pt-3 border-top text-center small text-dark">
                        <div><strong>Username:</strong> admin</div>
                        <div><strong>Password:</strong> password123</div>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="{{ route('katalog.index') }}" class="text-decoration-none small fw-semibold">← Kembali ke Halaman Depan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggle-password');

    toggleBtn.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        toggleBtn.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
    });
</script>
</body>
</html>