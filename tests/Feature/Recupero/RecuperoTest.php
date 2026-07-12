<?php

namespace Tests\Feature\Recupero;

use App\Models\Internacion;
use Tests\TestCase;

class RecuperoTest extends TestCase
{
    private function auth(): static
    {
        return $this->loginAs('recupero');
    }

    public function test_home_muestra_stat_cards(): void
    {
        $this->auth()->get('/recupero/home')
             ->assertStatus(200)
             ->assertSee('Internaciones')
             ->assertSee('Autorizaciones totales')
             ->assertSee('Autorizadas')
             ->assertSee('Finalizadas');
    }

    public function test_listado_internaciones_es_accesible(): void
    {
        $this->auth()->get('/recupero/internaciones')
             ->assertStatus(200)
             ->assertSee('Internaciones');
    }

    public function test_busqueda_internaciones_por_dni(): void
    {
        $this->auth()->get('/recupero/internaciones?q=12345678')
             ->assertStatus(200);
    }

    public function test_busqueda_internaciones_por_prestacion(): void
    {
        $this->auth()->get('/recupero/internaciones?q=GrupoSur')
             ->assertStatus(200);
    }

    public function test_ajax_data_internaciones_devuelve_json_paginado(): void
    {
        $this->auth()->get('/recupero/internaciones/data?draw=1&start=0&length=10')
             ->assertStatus(200)
             ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
    }

    public function test_ajax_data_internaciones_filtro_no_rompe(): void
    {
        $this->auth()->get('/recupero/internaciones/data?draw=1&start=0&length=10&q=GrupoSur')
             ->assertStatus(200);
    }

    public function test_show_internacion_existente(): void
    {
        $id = Internacion::value('ID');

        if (!$id) {
            $this->markTestSkipped('No hay internaciones en la BD.');
        }

        $this->auth()->get("/recupero/internaciones/{$id}")
             ->assertStatus(200)
             ->assertSee((string) $id);
    }

    public function test_show_internacion_inexistente_devuelve_404(): void
    {
        $this->auth()->get('/recupero/internaciones/99999999')
             ->assertStatus(404);
    }

    public function test_busqueda_afiliados_sin_query_muestra_formulario(): void
    {
        $this->auth()->get('/recupero/afiliados')
             ->assertStatus(200)
             ->assertSee('Buscar Afiliado');
    }

    public function test_busqueda_afiliados_con_query_devuelve_resultados(): void
    {
        $response = $this->auth()->get('/recupero/afiliados?q=garcia');
        $response->assertStatus(200);
    }

    public function test_busqueda_afiliados_sin_resultados_no_rompe(): void
    {
        $this->auth()->get('/recupero/afiliados?q=xzxzxzxzxzxzxz')
             ->assertStatus(200)
             ->assertSee('Sin resultados');
    }

    public function test_show_afiliado_existente(): void
    {
        $nro_doc = \App\Models\Afiliado::value('NRO_DOC');

        if (!$nro_doc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $this->auth()->get("/recupero/afiliados/{$nro_doc}")
             ->assertStatus(200);
    }

    public function test_show_afiliado_inexistente_devuelve_404(): void
    {
        $this->auth()->get('/recupero/afiliados/00000001')
             ->assertStatus(404);
    }

    public function test_rol_incorrecto_no_puede_acceder(): void
    {
        $this->loginAs('admin')->get('/recupero/home')->assertStatus(403);
        $this->loginAs('liquidaciones')->get('/recupero/internaciones')->assertStatus(403);
    }
}
