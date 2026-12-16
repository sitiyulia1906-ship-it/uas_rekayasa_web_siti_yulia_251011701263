<?php

namespace App\Http\Controllers;

use App\Models\ProdukUmkm;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukUmkmController extends Controller
{
    private function filteredQuery(Request $request): Builder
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

        return $query->orderByDesc('id_produk');
    }

    public function index(Request $request)
    {
        $produks = $this->filteredQuery($request)->get();
        $kategoris = ProdukUmkm::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('produk.index', compact('produks', 'kategoris'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('produk-umkm', 'public');
        }

        ProdukUmkm::create($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Data produk UMKM berhasil ditambahkan.');
    }

    public function edit(ProdukUmkm $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, ProdukUmkm $produk)
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('produk-umkm', 'public');
        }

        $produk->update($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Data produk UMKM berhasil diperbarui.');
    }

    public function destroy(ProdukUmkm $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Data produk UMKM berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $produks = $this->filteredQuery($request)->get();

        $pdf = Pdf::loadView('produk.pdf', compact('produks'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-produk-umkm.pdf');
    }
}