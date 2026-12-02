<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerSetupController
{
    public function create(): View|RedirectResponse
    {
        if (filled(auth()->user()->nama_toko)) {
            return redirect()->route('seller.entry');
        }

        return view('auth.seller-setup');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_toko' => ['required', 'string', 'max:100'],
        ], [
            'nama_toko.required' => 'Isi nama toko atau nama penjual terlebih dahulu.',
        ]);

        $request->user()->update($data);
        $request->session()->forget('seller_entered_store');

        return redirect()->route('seller.entry')->with('success', 'Profil toko berhasil disimpan. Selamat datang!');
    }
}
