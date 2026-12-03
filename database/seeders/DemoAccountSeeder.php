<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Stan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountSeeder extends Seeder
{
    public const PASSWORD = 'Kantin123!';

    public function run(): void
    {
        $akun = [
            ['name' => 'Admin Kantin', 'email' => 'admin@kantin.test', 'role' => 'admin'],
            ['name' => 'Pembeli', 'email' => 'pembeli@kantin.test', 'role' => 'pembeli'],
            ['name' => 'Penjual Stan Nasi', 'email' => 'penjual@kantin.test', 'role' => 'penjual', 'stan' => 'Stan Nasi'],
            ['name' => 'Penjual Gorengan', 'email' => 'gorengan@kantin.test', 'role' => 'penjual', 'stan' => 'Penjual Gorengan'],
            ['name' => 'Koperasi PCR', 'email' => 'koperasi@kantin.test', 'role' => 'penjual', 'stan' => 'Koperasi PCR'],
            ['name' => 'Driver', 'email' => 'driver@kantin.test', 'role' => 'driver', 'nim' => '2331001', 'no_hp' => '081234567890'],
            // Contoh pendaftar driver yang menunggu persetujuan admin.
            ['name' => 'Calon Driver', 'email' => 'driver.baru@kantin.test', 'role' => 'driver', 'nim' => '2331002', 'no_hp' => '081298765432', 'status' => User::STATUS_MENUNGGU],
        ];

        foreach ($akun as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);
            $user->name = $data['name'];
            $user->role = $data['role'];
            $user->status = $data['status'] ?? User::STATUS_AKTIF;
            $user->nim = $data['nim'] ?? $user->nim;
            $user->no_hp = $data['no_hp'] ?? $user->no_hp;

            if (isset($data['stan']) && $stan = Stan::where('nama_stan', $data['stan'])->first()) {
                $user->nama_toko = $stan->nama_stan;
                $user->stan_id = $stan->id;
            }

            // Selalu direset agar akun demo bisa dipakai login meski data lama masih ada.
            $user->password = Hash::make(self::PASSWORD);
            $user->save();
        }

        Order::whereIn('nomor', ['ORD-2484', 'ORD-2483', 'ORD-2481', 'ORD-2478', 'ORD-2412'])
            ->update(['pembeli' => 'Pembeli']);
    }
}
