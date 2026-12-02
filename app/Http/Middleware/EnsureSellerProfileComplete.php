<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role === 'penjual' && blank($request->user()->nama_toko)) {
            return redirect()->route('seller.setup');
        }

        if ($request->user()?->role === 'penjual' && ! $request->session()->get('seller_entered_store', false)) {
            return redirect()->route('seller.entry');
        }

        return $next($request);
    }
}
