<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModule
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $tenant = app('tenancy')->current();

        if ($tenant && !$tenant->config("modules.{$module}", true)) {
            return response()->view('errors.modulo-deshabilitado', ['tenant' => $tenant], 403);
        }

        return $next($request);
    }
}
