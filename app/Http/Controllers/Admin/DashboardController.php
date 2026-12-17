<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Pengaduan;
use App\Models\Stan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('manajemen.dashboard', [
            'totalStan' => Stan::count(),
            'stanAktif' => Stan::where('is_aktif', true)->count(),
            'totalPenjual' => User::where('role', 'penjual')->count(),
            'driverAktif' => User::where('role', 'driver')->where('status', User::STATUS_AKTIF)->count(),
            'totalPesanan' => Order::count(),
            'pengaduanBaru' => Pengaduan::where('status', 'baru')->count(),
            'menunggu' => User::where('role', 'driver')->where('status', User::STATUS_MENUNGGU)->latest()->get(),
        ]);
    }
}
