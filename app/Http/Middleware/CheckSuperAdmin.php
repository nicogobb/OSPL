<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('superadmin_authenticated')) {
            return redirect()->route('superadmin.login');
        }

        return $next($request);
    }
}
