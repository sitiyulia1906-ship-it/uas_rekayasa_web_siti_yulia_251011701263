<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} - Detail Produk UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('katalog.index') }}">Katalog Produk UMKM</a>
        <a href="{{ route('katalog.index') }}" class="btn btn-outline-light btn-sm">← Kembali ke Katalog</a>
    </div>
</nav>

<div class="container pb-5">
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                @if ($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}" class="img-fluid w-100 h-100" alt="{{ $produk->nama_produk }}" style="max-height: 420px; object-fit: cover;">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100" style="min-height: 300px;">
                        Tidak Ada Gambar
                    </div>
                @endif
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-info text-dark">{{ $produk->kategori }}</span>
                        <span class="text-muted small">ID Produk: #{{ $produk->id_produk }}</span>
                    </div>
                    <h2 class="card-title mb-2">{{ $produk->nama_produk }}</h2>
                    <h4 class="text-primary fw-bold mb-3">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>
                    <hr>
                    <h6 class="fw-semibold">Deskripsi Produk</h6>
                    <p class="text-muted mb-0" style="white-space: pre-line;">{{ $produk->deskripsi }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>