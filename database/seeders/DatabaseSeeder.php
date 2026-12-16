<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin UMKM',
                'email' => 'admin@umkm.local',
                'password' => Hash::make('password123'),
            ]
        );

        DB::table('produk_umkm')->insert([
            [
                'gambar' => 'produk-umkm/dimsum keju.jfif',
                'nama_produk' => 'Dimsum Keju (Crispy & Cheesy)',
                'kategori' => 'Dimsum & Gorengan',
                'harga' => 15000,
                'deskripsi' => 'Dimsum goreng renyah di luar dengan isian keju lumer dan gurih di bagian dalam.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/kopi.jfif',
                'nama_produk' => 'Kopi & Co. Botol (Varian Kopi & Susu)',
                'kategori' => 'Kopi & Susu',
                'harga' => 18000,
                'deskripsi' => 'Paket minuman kopi dan susu botol dingin (KOPI & CO.) dengan berbagai pilihan rasa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/Donut.jfif',
                'nama_produk' => "Sweet Donut's Box",
                'kategori' => 'Donat',
                'harga' => 20000,
                'deskripsi' => 'Aneka donat manis dengan aneka topping cokelat dan meses.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/risolia.jfif',
                'nama_produk' => 'Risolia Aneka Risol & Sosis Solo',
                'kategori' => 'Risol & Sosis Solo',
                'harga' => 3500,
                'deskripsi' => 'Aneka risol dan sosis solo berbagai varian rasa dan isian.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/mochi.jfif',
                'nama_produk' => 'Menu Mochi Aneka Topping',
                'kategori' => 'Mochi',
                'harga' => 15000,
                'deskripsi' => 'Kue mochi lembut dengan aneka topping buah, cokelat, oreo, dan matcha.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/popis pisang.jfif',
                'nama_produk' => 'Popis Pisang Box (Aneka Flavour & Topping)',
                'kategori' => 'Olahan Pisang',
                'harga' => 18000,
                'deskripsi' => 'Pisang manis dalam box dengan pilihan rasa Dip Dip, Mix, Milo, Nestum, Cheese, dan Redvelvet.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/Samyang roll.jfif',
                'nama_produk' => 'Samyang Roll & Saus Keju',
                'kategori' => 'Mi & Roll',
                'harga' => 22000,
                'deskripsi' => 'Gulungan mi pedas ala Samyang dengan wijen, nori, dan saus keju.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/matcha.jfif',
                'nama_produk' => 'Iced Matcha Cream',
                'kategori' => 'Minuman Matcha',
                'harga' => 18000,
                'deskripsi' => 'Minuman matcha susu dingin dengan topping krim kocok dan taburan bubuk matcha.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/Sushi.jfif',
                'nama_produk' => 'Sushi Menu Box',
                'kategori' => 'Sushi',
                'harga' => 25000,
                'deskripsi' => 'Beragam pilihan sushi roll, nigiri, dan gunkan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gambar' => 'produk-umkm/pancong.jfif',
                'nama_produk' => 'The Pancong Cokelat',
                'kategori' => 'Kue Pancong',
                'harga' => 12000,
                'deskripsi' => 'Kue pancong hangat dengan lelehan cokelat di atasnya.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
    'gambar' => 'produk-umkm/Keripik Singkong Renyah dan Gurih.jfif',
    'nama_produk' => 'Keripik Singkong Renyah Rasa Original (100gr)',
    'kategori' => 'Keripik & Camilan Kering',
    'harga' => 12000,
    'deskripsi' => 'Keripik singkong tipis dan kriuk dari 100% singkong pilihan dengan cita rasa original yang gurih dan nagih. Diolah tanpa bahan pengawet sehingga pas jadi teman santai, nonton, atau camilan harian di rumah.',
    'created_at' => now(),
    'updated_at' => now(),
],
[
    'gambar' => 'produk-umkm/Chips _ Desain Kemasan _ Kentang Goreng Pisang.jfif',
    'nama_produk' => 'Naadah Krunch Banana Chips (Keripik Pisang Renyah)',
    'kategori' => 'Keripik & Camilan Kering',
    'harga' => 15000,
    'deskripsi' => 'Irisan keripik pisang renyah dengan tekstur kriuk di setiap gigitan dan rasa manis gurih yang bikin susah berhenti. Dikemas praktis dalam pouch kekinian yang cocok untuk bekal perjalanan maupun camilan sore.',
    'created_at' => now(),
    'updated_at' => now(),
],
        ]);
    }
}