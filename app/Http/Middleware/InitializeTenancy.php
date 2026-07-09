<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class InitializeTenancy
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenancy = app('tenancy');

        // Intentar identificar tenant por subdomain
        $host  = $request->getHost();
        $parts = explode('.', $host);

        // Si hay 3+ partes (subdomain.domain.tld), el primer segmento es el slug
        if (count($parts) >= 3) {
            $slug = $parts[0];
            $this->tryActivate($slug, $tenancy);
        }

        // Fallback para desarrollo local / tests (TENANCY_FALLBACK en .env)
        if (!$tenancy->initialized()) {
            $fallback = config('tenancy.fallback_tenant');
            if ($fallback) {
                $this->tryActivate($fallback, $tenancy);
            }
        }

        // Siempre compartir $tenant a todas las vistas (null si no hay tenant activo)
        View::share('tenant', $tenancy->current());

        return $next($request);
    }

    private function tryActivate(string $slug, $tenancy): void
    {
        try {
            $tenant = Tenant::on('landlord')
                ->where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if ($tenant) {
                $tenancy->initialize($tenant);
            }
        } catch (\Throwable) {
            // Landlord DB no disponible (primera instalación, tests sin setup, etc.)
        }
    }
}
