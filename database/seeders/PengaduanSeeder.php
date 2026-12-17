<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $pembeli = User::where('email', 'pembeli@kantin.test')->firstOrFail();

        Pengaduan::updateOrCreate(
            ['user_id' => $pembeli->id, 'isi' => 'Pesanan saya dibatalkan penjual, tetapi saya belum tahu apakah uangnya perlu dikembalikan.'],
            [
                'order_id' => Order::where('nomor', 'ORD-2470')->value('id'),
                'kategori' => 'pembayaran',
                'status' => 'baru',
            ]
        );
    }
}
