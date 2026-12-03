<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        abort_unless($request->user() && $request->user()->isAktif() && in_array($request->user()->role, $roles, true), 403, 'Kamu tidak memiliki akses ke halaman ini.');

        return $next($request);
    }
}
