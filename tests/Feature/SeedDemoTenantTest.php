<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SeedDemoTenantTest extends TestCase
{
    // No usa DatabaseTransactions a propósito: el comando opera sobre la conexión 'tenant'
    // apuntada a la DB del tenant "test" (una DB física aparte de la que usa la suite por
    // default), no sobre la conexión 'mysql' que envuelven las transacciones de test. Dejar
    // la demo poblada al terminar es el comportamiento esperado, no un efecto secundario a limpiar.

    public function test_siembra_la_demo_con_los_4_usuarios_de_rol_y_datos_de_negocio(): void
    {
        $this->artisan('tenant:seed-demo test')->assertExitCode(0);

        config(['database.connections.tenant.database' => 'test']);
        DB::purge('tenant');
        $db = DB::connection('tenant');

        // Solo los 4 módulos habilitados para esta demo (admin/autorizaciones/auditoria/liquidaciones).
        $this->assertSame(4, $db->table('users')->count());
        $this->assertSame(0, $db->table('users')->where('FIRST', '!=', 'NO')->count());
        $this->assertGreaterThan(0, $db->table('afiliados')->count());
        $this->assertGreaterThan(0, $db->table('autorizaciones')->count());
    }

    public function test_correrlo_de_nuevo_es_idempotente(): void
    {
        $this->artisan('tenant:seed-demo test')->assertExitCode(0);
        $this->artisan('tenant:seed-demo test')->assertExitCode(0);

        config(['database.connections.tenant.database' => 'test']);
        DB::purge('tenant');
        $db = DB::connection('tenant');

        // Sin duplicar: sigue siendo exactamente 1 usuario por rol, no 2.
        $this->assertSame(4, $db->table('users')->count());
        $this->assertSame(1, $db->table('users')->where('username', 'admin')->count());
    }

    public function test_slug_inexistente_no_rompe(): void
    {
        $this->artisan('tenant:seed-demo no-existe-' . uniqid())->assertExitCode(1);
    }
}
