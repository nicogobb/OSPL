<?php

namespace Tests\Unit;

use App\Http\Middleware\CheckModule;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Tests\TestCase;

class CheckModuleTest extends TestCase
{
    // Se swapea el singleton 'tenancy' por un stub en memoria — no toca la conexión DB real,
    // ni la 'tenant' ni la 'mysql' (ver nota en TenantModuleToggleTest sobre por qué evitar
    // inicializar TenantManager de verdad en un test: reconfigura la conexión default).
    private function fakeTenancyCon(?Tenant $tenant): void
    {
        app()->instance('tenancy', new class($tenant) {
            public function __construct(private ?Tenant $tenant) {}
            public function current(): ?Tenant
            {
                return $this->tenant;
            }
        });
    }

    public function test_modulo_deshabilitado_muestra_vista_en_vez_de_404(): void
    {
        $tenant = new Tenant(['config' => ['modules' => ['saludmental' => false]]]);
        $this->fakeTenancyCon($tenant);

        $response = (new CheckModule())->handle(
            Request::create('/saludmental/home'),
            fn ($r) => response('ok'),
            'saludmental'
        );

        $this->assertSame(403, $response->getStatusCode());
        $this->assertStringContainsString('Módulo no disponible', $response->getContent());
    }

    public function test_modulo_habilitado_deja_pasar(): void
    {
        $tenant = new Tenant(['config' => ['modules' => ['saludmental' => true]]]);
        $this->fakeTenancyCon($tenant);

        $response = (new CheckModule())->handle(
            Request::create('/saludmental/home'),
            fn ($r) => response('ok'),
            'saludmental'
        );

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('ok', $response->getContent());
    }

    public function test_sin_tenant_activo_deja_pasar(): void
    {
        // Sin tenant (ej. dev sin TENANCY_FALLBACK, o landlord/superadmin) no se restringe nada.
        $this->fakeTenancyCon(null);

        $response = (new CheckModule())->handle(
            Request::create('/saludmental/home'),
            fn ($r) => response('ok'),
            'saludmental'
        );

        $this->assertSame(200, $response->getStatusCode());
    }
}
