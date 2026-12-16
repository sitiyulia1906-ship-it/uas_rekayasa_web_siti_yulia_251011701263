<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data Produk UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            overflow-x: hidden;
            background-color: #f4f6f9;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 245px;
            min-width: 245px;
            position: relative;
            background-image: url("{{ asset('images/bg-dashboard.jfif') }}");
            background-size: cover;
            background-position: center;
            color: #ffffff;
            display: flex;
            flex-direction: column;
        }
        .sidebar::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(24, 28, 40, 0.52);
            z-index: 0;
        }
        .sidebar > * {
            position: relative;
            z-index: 1;
        }
        .sidebar-brand {
            padding: 18px 20px;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            background: rgba(0, 0, 0, 0.35);
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
        }
        .sidebar-section {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #ffffff;
            padding: 18px 20px 8px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.7);
        }
        .sidebar .nav-link {
            color: #ffffff;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            border-left: 3px solid transparent;
            background: rgba(0, 0, 0, 0.35);
            margin: 3px 8px;
            border-radius: 6px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: rgba(85, 110, 230, 0.75);
            border-left-color: #ffffff;
        }
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-image: linear-gradient(rgba(250, 245, 238, 0.48), rgba(250, 245, 238, 0.56)), url("{{ asset('images/bg-dashboard.jfif') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .topbar {
            background-color: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid #e9ecef;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .content-body {
            padding: 24px;
            flex: 1;
        }
        .card-dashboard {
            background: rgba(255, 255, 255, 0.94);
        }
        .footer-bar {
            background-color: rgba(255, 255, 255, 0.94);
            border-top: 1px solid #e9ecef;
            padding: 12px 24px;
            font-size: 12px;
            color: #6c757d;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        @media (max-width: 767.98px) {
            .wrapper {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">
            Dashboard <span class="badge bg-primary ms-1" style="font-size: 10px;">UMKM</span>
        </div>
        <div class="sidebar-section">Menu</div>
        <nav class="nav flex-column">
            <a class="nav-link" href="{{ route('katalog.index') }}">Halaman Publik</a>
            <a class="nav-link active" href="{{ route('produk.index') }}">Data Produk UMKM</a>
        </nav>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2" style="max-width: 320px; width: 100%;">
                <input type="text" id="quick-search" class="form-control form-control-sm rounded-pill bg-light" placeholder="Search...">
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="small fw-semibold text-dark">{{ auth()->user()->name ?? 'Admin UMKM' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            </div>
        </header>

        <main class="content-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="mb-0 fw-bold text-dark">Data Produk UMKM</h5>
                <div class="small text-muted">
                    <a href="{{ route('produk.index') }}" class="text-decoration-none text-muted">Dashboard</a>
                    <span class="mx-1">/</span>
                    <span>Data Produk UMKM</span>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm card-dashboard">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
                            <a href="{{ route('produk.exportPdf', request()->only(['search', 'kategori'])) }}" class="btn btn-danger btn-sm" target="_blank">Export PDF</a>
                        </div>

                        <form method="GET" action="{{ route('produk.index') }}" class="d-flex flex-wrap gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 190px;" placeholder="Filter kata kunci...">
                            <select name="kategori" class="form-select form-select-sm" style="width: 165px;">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategoris as $kat)
                                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                            @if (request()->filled('search') || request()->filled('kategori'))
                                <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                            @endif
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table id="tabel-produk" class="table table-bordered table-hover align-middle w-100 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>ID Produk</th>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Deskripsi</th>
                                    <th style="width: 135px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produks as $index => $produk)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $produk->id_produk }}</td>
                                        <td>
                                            @if ($produk->gambar)
                                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="rounded" style="width: 56px; height: 56px; object-fit: cover;">
                                            @else
                                                <span class="badge bg-secondary">Kosong</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                                        <td><span class="badge bg-info text-dark">{{ $produk->kategori }}</span></td>
                                        <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($produk->deskripsi, 70) }}</td>
                                        <td>
                                            <a href="{{ route('produk.edit', $produk->id_produk) }}" class="btn btn-success btn-sm">Edit</a>
                                            <form action="{{ route('produk.destroy', $produk->id_produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer-bar">
            <span>Rekayasa Web | Prodi Sistem Informasi</span>
            <span>Universitas Pamulang</span>
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        const table = $('#tabel-produk').DataTable({
            language: {
                emptyTable: "Belum ada data produk UMKM.",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 data",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });

        $('#quick-search').on('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>
</body>
</html>