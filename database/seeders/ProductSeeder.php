<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Stan;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            'Stan Nasi' => [
                ['nama_produk' => 'Nasi ayam geprek', 'kategori' => 'Menu favorit', 'deskripsi' => 'Ayam geprek, nasi hangat, dan sambal pilihan.', 'harga' => 18000, 'stok' => 12],
                ['nama_produk' => 'Nasi goreng spesial', 'kategori' => 'Menu utama', 'deskripsi' => 'Nasi goreng dengan telur dan sayuran.', 'harga' => 20000, 'stok' => 9],
                ['nama_produk' => 'Mie goreng spesial', 'kategori' => 'Menu utama', 'deskripsi' => 'Mie goreng dengan telur dan sayuran.', 'harga' => 22000, 'stok' => 8],
                ['nama_produk' => 'Es teh lemon', 'kategori' => 'Minuman', 'deskripsi' => 'Teh segar dengan perasan lemon.', 'harga' => 8000, 'stok' => 20],
            ],
            'Penjual Gorengan' => [
                ['nama_produk' => 'Risol mayo', 'kategori' => 'Camilan', 'deskripsi' => 'Risol isi mayo dan sayuran.', 'harga' => 5000, 'stok' => 15],
                ['nama_produk' => 'Bakwan sayur', 'kategori' => 'Camilan', 'deskripsi' => 'Bakwan sayur renyah, dibuat setiap hari.', 'harga' => 3000, 'stok' => 25],
            ],
            'Koperasi PCR' => [
                ['nama_produk' => 'Air mineral', 'kategori' => 'Minuman', 'deskripsi' => 'Air mineral botol 600 ml.', 'harga' => 5000, 'stok' => 24],
                ['nama_produk' => 'Roti cokelat', 'kategori' => 'Camilan', 'deskripsi' => 'Roti lembut isi cokelat.', 'harga' => 7000, 'stok' => 10],
            ],
        ];

        foreach ($menu as $namaStan => $products) {
            $stan = Stan::where('nama_stan', $namaStan)->first();

            if (! $stan) {
                continue;
            }

            foreach ($products as $product) {
                Product::updateOrCreate(
                    ['stan_id' => $stan->id, 'nama_produk' => $product['nama_produk']],
                    $product + ['stan_id' => $stan->id, 'is_aktif' => true]
                );
            }
        }
    }
}
