<?php

namespace Tests\Feature\Liquidaciones;

use Tests\TestCase;

class LiquidacionesTest extends TestCase
{
    private function auth(): static
    {
        return $this->loginAs('liquidaciones');
    }

    public function test_home_muestra_stat_cards(): void
    {
        $this->auth()->get('/liquidaciones/home')
             ->assertStatus(200)
             ->assertSee('Autorizaciones autorizadas')
             ->assertSee('Traslados autorizados')
             ->assertSee('Internaciones')
             ->assertSee('Medicaciones autorizadas');
    }

    public function test_listado_autorizaciones_es_accesible(): void
    {
        $this->auth()->get('/liquidaciones/autorizaciones')
             ->assertStatus(200)
             ->assertSee('Autorizaciones para Liquidar');
    }

    public function test_filtro_prestador_no_rompe(): void
    {
        $this->auth()->get('/liquidaciones/autorizaciones?prestador=hospital')
             ->assertStatus(200);
    }

    public function test_filtro_fechas_no_rompe(): void
    {
        $this->auth()->get('/liquidaciones/autorizaciones?desde=2024-01-01&hasta=2024-12-31')
             ->assertStatus(200);
    }

    public function test_show_autorizacion_existente(): void
    {
        $id = \App\Models\Autorizacion::where('ESTADO', 'autorizada')->value('ID_DOCUMENTO');

        if (!$id) {
            $this->markTestSkipped('No hay autorizaciones con estado autorizada en la BD.');
        }

        $this->auth()->get("/liquidaciones/autorizaciones/{$id}")
             ->assertStatus(200)
             ->assertSee((string) $id);
    }

    public function test_show_autorizacion_inexistente_devuelve_404(): void
    {
        $this->auth()->get('/liquidaciones/autorizaciones/99999999')
             ->assertStatus(404);
    }

    public function test_listado_traslados_es_accesible(): void
    {
        $this->auth()->get('/liquidaciones/traslados')
             ->assertStatus(200)
             ->assertSee('Traslados');
    }

    public function test_filtro_estado_traslados(): void
    {
        $this->auth()->get('/liquidaciones/traslados?estado=AUTORIZADO')
             ->assertStatus(200);
    }

    public function test_filtro_busqueda_traslados(): void
    {
        $this->auth()->get('/liquidaciones/traslados?q=garcia')
             ->assertStatus(200);
    }

    public function test_listado_internaciones_es_accesible(): void
    {
        $this->auth()->get('/liquidaciones/internaciones')
             ->assertStatus(200)
             ->assertSee('Internaciones');
    }

    public function test_filtro_busqueda_internaciones(): void
    {
        $this->auth()->get('/liquidaciones/internaciones?q=rosario')
             ->assertStatus(200);
    }

    public function test_listado_medicacion_es_accesible(): void
    {
        $this->auth()->get('/liquidaciones/medicacion')
             ->assertStatus(200)
             ->assertSee('Medicación');
    }

    public function test_filtro_estado_medicacion(): void
    {
        $this->auth()->get('/liquidaciones/medicacion?estado=AUTORIZADO')
             ->assertStatus(200);
    }

    public function test_rol_incorrecto_no_puede_acceder(): void
    {
        $this->loginAs('admin')->get('/liquidaciones/home')->assertStatus(403);
        $this->loginAs('recupero')->get('/liquidaciones/autorizaciones')->assertStatus(403);
    }
}
