<?php

namespace Tests\Feature\SuperAdmin;

use App\Models\Tenant;
use Tests\TestCase;

class TenantModuleToggleTest extends TestCase
{
    // La conexión `landlord` no queda envuelta en transacción de test (solo la default lo está),
    // así que este tenant de prueba se crea y se borra a mano para no ensuciar la BD compartida.
    private function crearTenantDePrueba(): Tenant
    {
        return Tenant::on('landlord')->create([
            'name'      => 'Tenant de prueba (test)',
            'slug'      => 'test-toggle-' . uniqid(),
            'database'  => 'test_toggle_db',
            'is_active' => true,
            'config'    => [
                'modules' => [
                    'autorizaciones' => true, 'auditoria' => true, 'saludmental' => true,
                    'liquidaciones' => true, 'recupero' => true, 'comun' => true,
                ],
            ],
        ]);
    }

    private function auth(): static
    {
        return $this->withSession(['superadmin_authenticated' => true]);
    }

    public function test_desmarcar_un_modulo_lo_deshabilita(): void
    {
        $tenant = $this->crearTenantDePrueba();

        try {
            // Simula el checkbox desmarcado: el campo module_saludmental directamente no
            // viaja en el POST (así se comportan los checkboxes HTML sin marcar).
            $this->auth()->put("/superadmin/tenants/{$tenant->id}", [
                'name'     => $tenant->name,
                'database' => $tenant->database,
                'is_active'=> '1',
                'module_autorizaciones' => '1',
                'module_auditoria'      => '1',
                // module_saludmental omitido a propósito
                'module_liquidaciones'  => '1',
                'module_recupero'       => '1',
                'module_comun'          => '1',
            ])->assertRedirect(route('superadmin.tenants.show', $tenant->id));

            $tenant->refresh();

            $this->assertFalse($tenant->config('modules.saludmental'));
            $this->assertTrue($tenant->config('modules.autorizaciones'));
        } finally {
            $tenant->delete();
        }
    }

    public function test_todos_marcados_quedan_todos_habilitados(): void
    {
        $tenant = $this->crearTenantDePrueba();

        try {
            $this->auth()->put("/superadmin/tenants/{$tenant->id}", [
                'name'     => $tenant->name,
                'database' => $tenant->database,
                'is_active'=> '1',
                'module_autorizaciones' => '1',
                'module_auditoria'      => '1',
                'module_saludmental'    => '1',
                'module_liquidaciones'  => '1',
                'module_recupero'       => '1',
                'module_comun'          => '1',
            ])->assertRedirect();

            $tenant->refresh();

            foreach (['autorizaciones','auditoria','saludmental','liquidaciones','recupero','comun'] as $mod) {
                $this->assertTrue($tenant->config("modules.{$mod}"), "Se esperaba {$mod} habilitado.");
            }
        } finally {
            $tenant->delete();
        }
    }
}
