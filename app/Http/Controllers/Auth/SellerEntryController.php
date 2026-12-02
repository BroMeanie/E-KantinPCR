<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerEntryController
{
    public function show(): View|RedirectResponse
    {
        if (blank(auth()->user()->nama_toko)) {
            return redirect()->route('seller.setup');
        }

        return view('auth.seller-entry');
    }

    public function enter(Request $request): RedirectResponse
    {
        abort_if(blank($request->user()->nama_toko), 403);
        $request->session()->put('seller_entered_store', true);

        return redirect()->route('kantin.penjual');
    }
}
