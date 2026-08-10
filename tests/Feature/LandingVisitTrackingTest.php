<?php

namespace Tests\Feature;

use App\Models\LandingVisit;
use App\Models\Prospecto;
use Tests\TestCase;

class LandingVisitTrackingTest extends TestCase
{
    // La conexión `landlord` no queda envuelta en transacción de test (ver TenantModuleToggleTest),
    // así que las filas de prueba se crean y se borran a mano para no ensuciar la BD compartida.
    public function test_visitar_la_landing_registra_una_visita(): void
    {
        $antes = LandingVisit::count();

        $this->get('/')->assertOk();

        $this->assertSame($antes + 1, LandingVisit::count());

        $visita = LandingVisit::latest('id')->first();
        $this->assertNull($visita->prospecto_id);

        $visita->delete();
    }

    public function test_visitar_con_p_asocia_el_prospecto(): void
    {
        $prospecto = Prospecto::on('landlord')->create([
            'fuente_id' => 'TEST-' . uniqid(),
            'fuente'    => 'RNAS-SSSalud',
            'nombre'    => 'Prospecto de Prueba',
            'prioridad' => 'A',
            'estado'    => 'sin_contactar',
        ]);

        try {
            $this->get('/?p=' . $prospecto->id)->assertOk();

            $visita = LandingVisit::latest('id')->first();
            $this->assertSame($prospecto->id, $visita->prospecto_id);
            $visita->delete();
        } finally {
            $prospecto->delete();
        }
    }

    public function test_p_inexistente_no_rompe_ni_asocia_nada(): void
    {
        $this->get('/?p=999999')->assertOk();

        $visita = LandingVisit::latest('id')->first();
        $this->assertNull($visita->prospecto_id);
        $visita->delete();
    }
}
