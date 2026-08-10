<?php

namespace Tests\Feature;

use App\Models\LandingVisit;
use App\Models\Prospecto;
use Tests\TestCase;

class LandingVisitTrackingTest extends TestCase
{
    // La conexión `landlord` no queda envuelta en transacción de test (ver TenantModuleToggleTest),
    // así que las filas de prueba se crean y se borran a mano para no ensuciar la BD compartida.
    public function test_visitar_la_landing_sin_p_no_registra_nada(): void
    {
        $antes = LandingVisit::count();

        $this->get('/')->assertOk();

        $this->assertSame($antes, LandingVisit::count());
    }

    public function test_visitar_con_p_valido_registra_y_asocia_el_prospecto(): void
    {
        $prospecto = Prospecto::on('landlord')->create([
            'fuente_id' => 'TEST-' . uniqid(),
            'fuente'    => 'RNAS-SSSalud',
            'nombre'    => 'Prospecto de Prueba',
            'prioridad' => 'A',
            'estado'    => 'sin_contactar',
        ]);

        try {
            $antes = LandingVisit::count();

            $this->get('/?p=' . $prospecto->id)->assertOk();

            $this->assertSame($antes + 1, LandingVisit::count());

            $visita = LandingVisit::latest('id')->first();
            $this->assertSame($prospecto->id, $visita->prospecto_id);
            $visita->delete();
        } finally {
            $prospecto->delete();
        }
    }

    public function test_p_inexistente_no_registra_nada(): void
    {
        $antes = LandingVisit::count();

        $this->get('/?p=999999')->assertOk();

        $this->assertSame($antes, LandingVisit::count());
    }

    public function test_dos_visitas_seguidas_del_mismo_prospecto_no_duplican(): void
    {
        $prospecto = Prospecto::on('landlord')->create([
            'fuente_id' => 'TEST-' . uniqid(),
            'fuente'    => 'RNAS-SSSalud',
            'nombre'    => 'Prospecto de Prueba',
            'prioridad' => 'A',
            'estado'    => 'sin_contactar',
        ]);

        try {
            $antes = LandingVisit::count();

            // Simula el escaneo de seguridad de Gmail (hit inmediato) + el click real de la persona.
            $this->get('/?p=' . $prospecto->id)->assertOk();
            $this->get('/?p=' . $prospecto->id)->assertOk();

            $this->assertSame($antes + 1, LandingVisit::count());

            LandingVisit::where('prospecto_id', $prospecto->id)->delete();
        } finally {
            $prospecto->delete();
        }
    }
}
