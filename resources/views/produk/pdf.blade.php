<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk UMKM</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }
        h2 {
            text-align: center;
            margin-bottom: 4px;
        }
        .subtitle {
            text-align: center;
            font-size: 10px;
            color: #555;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            vertical-align: middle;
        }
        th {
            background-color: #eaeaea;
            text-align: left;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PRODUK UMKM</h2>
    <div class="subtitle">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;" class="text-center">No</th>
                <th style="width: 55px;" class="text-center">ID Produk</th>
                <th style="width: 65px;" class="text-center">Gambar</th>
                <th>Nama Produk</th>
                <th style="width: 90px;">Kategori</th>
                <th style="width: 95px;" class="text-right">Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $index => $produk)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $produk->id_produk }}</td>
                    <td class="text-center">
                        @if ($produk->gambar && file_exists(public_path('storage/' . $produk->gambar)))
                            <img src="{{ public_path('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" style="width: 48px; height: 48px; object-fit: cover;">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $produk->nama_produk }}</td>
                    <td>{{ $produk->kategori }}</td>
                    <td class="text-right">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $produk->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data produk UMKM.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>