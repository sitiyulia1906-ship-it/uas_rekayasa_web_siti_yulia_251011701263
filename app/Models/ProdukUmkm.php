<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukUmkm extends Model
{
    use HasFactory;

    protected $table = 'produk_umkm';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'gambar',
        'nama_produk',
        'kategori',
        'harga',
        'deskripsi',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_produk';
    }
}