<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardRedirectController
{
    public function __invoke(): RedirectResponse
    {
        if (Auth::user()->role === 'penjual') {
            if (blank(Auth::user()->nama_toko)) {
                return redirect()->route('seller.setup');
            }

            return session('seller_entered_store', false)
                ? redirect()->route('kantin.penjual')
                : redirect()->route('seller.entry');
        }

        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pembeli' => redirect()->route('kantin.pembeli'),
            'driver' => redirect()->route('kantin.driver'),
            default => abort(403),
        };
    }
}
