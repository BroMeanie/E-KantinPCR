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
}
