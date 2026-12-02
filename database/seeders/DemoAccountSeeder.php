<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Pembeli', 'email' => 'pembeli@kantin.test', 'role' => 'pembeli'],
            ['name' => 'Penjual', 'email' => 'penjual@kantin.test', 'role' => 'penjual'],
            ['name' => 'Driver', 'email' => 'driver@kantin.test', 'role' => 'driver'],
        ] as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);
            $user->name = $account['name'];
            $user->role = $account['role'];

            if (! $user->exists) {
                $user->password = Hash::make('Kantin123!');
            }

            $user->save();
        }

        Order::whereIn('nomor', ['ORD-2484', 'ORD-2483', 'ORD-2481', 'ORD-2478', 'ORD-2412'])
            ->update(['pembeli' => 'Pembeli']);
    }
}
