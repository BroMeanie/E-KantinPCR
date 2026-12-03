<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(): View
    {
        $driver = User::where('role', 'driver')->latest()->get()->groupBy('status');

        return view('manajemen.driver.index', [
            'menunggu' => $driver->get(User::STATUS_MENUNGGU, collect()),
            'aktif' => $driver->get(User::STATUS_AKTIF, collect()),
            'ditolak' => $driver->get(User::STATUS_DITOLAK, collect()),
        ]);
    }

    public function setujui(User $driver): RedirectResponse
    {
        return $this->ubahStatus($driver, User::STATUS_AKTIF, "Driver {$driver->name} disetujui dan akunnya sekarang aktif.");
    }

    public function tolak(User $driver): RedirectResponse
    {
        return $this->ubahStatus($driver, User::STATUS_DITOLAK, "Pendaftaran driver {$driver->name} ditolak.");
    }

    private function ubahStatus(User $driver, string $status, string $pesan): RedirectResponse
    {
        abort_unless($driver->role === 'driver', 404);

        $driver->update(['status' => $status]);

        return back()->with('success', $pesan);
    }
}
