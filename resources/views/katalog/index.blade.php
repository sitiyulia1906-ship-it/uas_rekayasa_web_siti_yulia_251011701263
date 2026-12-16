<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-image: linear-gradient(rgba(248, 245, 240, 0.45), rgba(248, 245, 240, 0.55)), url("{{ asset('images/bg-home.jfif') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(2px);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('katalog.index') }}">Katalog Produk UMKM</a>
        <div class="d-flex gap-2">
            @auth
                <a href="{{ route('produk.index') }}" class="btn btn-warning btn-sm">Dashboard Admin</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login Admin</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="p-4 mb-4 glass-panel rounded-3 shadow-sm">
        <h3 class="fw-bold mb-1">Daftar Produk UMKM Unggulan</h3>
        <p class="text-muted mb-3">Jelajahi produk UMKM lokal berdasarkan kategori atau kata kunci pencarian.</p>

        <form method="GET" action="{{ route('katalog.index') }}" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama produk atau deskripsi...">
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-secondary w-100">Filter</button>
                @if (request()->filled('search') || request()->filled('kategori'))
                    <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse ($produks as $produk)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm glass-panel">
                    @if ($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" class="card-img-top" alt="{{ $produk->nama_produk }}" style="height: 210px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 210px;">
                            Tidak Ada Gambar
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-info text-dark">{{ $produk->kategori }}</span>
                            <small class="text-muted">ID: {{ $produk->id_produk }}</small>
                        </div>
                        <h5 class="card-title">{{ $produk->nama_produk }}</h5>
                        <p class="fw-bold text-dark mb-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                        <p class="card-text text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 100) }}</p>
                        <a href="{{ route('katalog.show', $produk->id_produk) }}" class="btn btn-outline-dark btn-sm mt-2">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center glass-panel">Belum ada data produk UMKM yang tersedia.</div>
            </div>
        @endforelse
    </div>
</div>
</body>
</html>