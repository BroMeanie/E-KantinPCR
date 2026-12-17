<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $buyer = User::where('email', 'pembeli@kantin.test')->firstOrFail();
        $driver = User::where('email', 'driver@kantin.test')->firstOrFail();
        $examples = [
            ['nomor' => 'ORD-2484', 'tujuan' => 'Gedung Teknik · Lantai 2', 'status' => 'menunggu_konfirmasi', 'products' => ['Nasi ayam geprek' => 2]],
            ['nomor' => 'ORD-2483', 'tujuan' => 'Perpustakaan PCR', 'status' => 'siap_diambil', 'products' => ['Mie goreng spesial' => 1]],
            ['nomor' => 'ORD-2485', 'tujuan' => 'Gedung Teknik · Lantai 1', 'status' => 'disiapkan', 'products' => ['Nasi goreng spesial' => 1]],
            ['nomor' => 'ORD-2481', 'tujuan' => 'Gedung Elektro · Lantai 1', 'status' => 'diantar', 'products' => ['Nasi goreng spesial' => 1]],
            ['nomor' => 'ORD-2478', 'tujuan' => 'Gedung Perpustakaan', 'status' => 'selesai', 'products' => ['Es teh lemon' => 2]],
            ['nomor' => 'ORD-2470', 'tujuan' => 'Gedung Administrasi', 'status' => 'dibatalkan', 'oleh' => 'penjual', 'alasan' => 'Stok habis', 'products' => ['Air mineral' => 1]],
            ['nomor' => 'ORD-2412', 'tujuan' => 'Gedung Administrasi', 'status' => 'selesai', 'products' => ['Air mineral' => 1, 'Roti cokelat' => 1]],
        ];

        foreach ($examples as $example) {
            $items = collect($example['products'])->map(function (int $quantity, string $name) {
                return Product::where('nama_produk', $name)->firstOrFail()->only(['id', 'nama_produk', 'harga']) + ['jumlah' => $quantity];
            });

            $stanId = Product::findOrFail($items->first()['id'])->stan_id;
            $subtotal = $items->sum(fn (array $item) => (float) $item['harga'] * $item['jumlah']);

            $order = Order::updateOrCreate(
                ['nomor' => $example['nomor']],
                [
                    'stan_id' => $stanId,
                    'pembeli_id' => $buyer->id,
                    'driver_id' => in_array($example['status'], ['diantar', 'selesai'], true) ? $driver->id : null,
                    'pembeli' => 'Pembeli',
                    'tujuan' => $example['tujuan'],
                    'status' => $example['status'],
                    'status_bayar' => $example['status'] === 'selesai' ? 'lunas' : 'belum_bayar',
                    'dibatalkan_oleh' => $example['oleh'] ?? null,
                    'alasan_batal' => $example['alasan'] ?? null,
                    'biaya_antar' => 4000,
                    'total' => $subtotal + 4000,
                ]
            );

            $order->items()->delete();

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['id'],
                    'nama_produk' => $item['nama_produk'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal' => (float) $item['harga'] * $item['jumlah'],
                ]);
            }
        }
    }
}
