<?php

namespace App\Http\Controllers;

use App\Models\ProdukUmkm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PublicProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = ProdukUmkm::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function (Builder $q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $produks = $query->orderByDesc('id_produk')->get();
        $kategoris = ProdukUmkm::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('katalog.index', compact('produks', 'kategoris'));
    }

    public function show(ProdukUmkm $produk)
    {
        return view('katalog.show', compact('produk'));
    }
}