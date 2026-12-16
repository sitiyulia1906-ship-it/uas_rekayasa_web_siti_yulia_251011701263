<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Produk UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('produk.index') }}">Admin Produk UMKM</a>
        <a href="{{ route('produk.index') }}" class="btn btn-outline-light btn-sm">← Kembali ke Dashboard</a>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="mb-3 fw-bold">Tambah Data Produk UMKM</h4>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <input
                                type="text"
                                name="nama_produk"
                                id="nama_produk"
                                value="{{ old('nama_produk') }}"
                                class="form-control @error('nama_produk') is-invalid @enderror"
                            >
                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input
                                type="text"
                                name="kategori"
                                id="kategori"
                                value="{{ old('kategori') }}"
                                class="form-control @error('kategori') is-invalid @enderror"
                                placeholder="Contoh: Kuliner, Kerajinan, Fashion"
                            >
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input
                                type="number"
                                name="harga"
                                id="harga"
                                value="{{ old('harga') }}"
                                class="form-control @error('harga') is-invalid @enderror"
                                min="0"
                            >
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Produk</label>
                            <input
                                type="file"
                                name="gambar"
                                id="gambar"
                                class="form-control @error('gambar') is-invalid @enderror"
                                accept="image/*"
                            >
                            <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea
                                name="deskripsi"
                                id="deskripsi"
                                rows="4"
                                class="form-control @error('deskripsi') is-invalid @enderror"
                            >{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>