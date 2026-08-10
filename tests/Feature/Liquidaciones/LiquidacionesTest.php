<?php

namespace Tests\Feature\Liquidaciones;

use App\Models\Autorizacion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LiquidacionesTest extends TestCase
{
    use DatabaseTransactions;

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

    public function test_ajax_data_devuelve_json_paginado(): void
    {
        // Tabla con 40k+ filas: el listado es server-side (DataTables + AJAX), igual patrón
        // que admin.autorizaciones.data — antes usaba paginate() + ->links() de Laravel, que
        // se renderizaba con clases de Tailwind (el layout es Bootstrap) y se veía roto.
        $this->auth()->get('/liquidaciones/autorizaciones/data?draw=1&start=0&length=10')
             ->assertStatus(200)
             ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
    }

    public function test_ajax_data_filtro_prestador_no_rompe(): void
    {
        $this->auth()->get('/liquidaciones/autorizaciones/data?draw=1&start=0&length=10&prestador=hospital')
             ->assertStatus(200);
    }

    public function test_ajax_data_filtro_fechas_no_rompe(): void
    {
        $this->auth()->get('/liquidaciones/autorizaciones/data?draw=1&start=0&length=10&desde=2024-01-01&hasta=2024-12-31')
             ->assertStatus(200);
    }

    public function test_show_autorizacion_existente(): void
    {
        $id = \App\Models\Autorizacion::whereIn('ESTADO', ['FINALIZADO', 'AUTORIZADO'])->value('ID_DOCUMENTO');

        if (!$id) {
            $this->markTestSkipped('No hay autorizaciones con estado FINALIZADO/AUTORIZADO en la BD.');
        }

        $this->auth()->get("/liquidaciones/autorizaciones/{$id}")
             ->assertStatus(200)
             ->assertSee((string) $id);
    }

    public function test_listado_autorizaciones_incluye_finalizadas_no_solo_autorizada(): void
    {
        // Bug real: el filtro comparaba contra el literal 'AUTORIZADA' (con A final), que
        // solo matcheaba 1 fila en toda la BD legacy — la inmensa mayoría de las autorizaciones
        // quedan en ESTADO='FINALIZADO'. El listado debe incluir ambos estados.
        //
        // Antes este test dependía de que la BD local ya tuviera autorizaciones reales cargadas
        // (fallaba en cualquier entorno con la tabla vacía, como una BD de test recién migrada).
        // Crea sus propios datos — se revierten solos por DatabaseTransactions.
        Autorizacion::create([
            'NRO_DOC' => '11111111', 'TITULO' => 'LAB', 'ESTADO' => 'FINALIZADO',
        ]);
        Autorizacion::create([
            'NRO_DOC' => '22222222', 'TITULO' => 'RX', 'ESTADO' => 'AUTORIZADO',
        ]);

        $total = Autorizacion::whereIn('ESTADO', ['FINALIZADO', 'AUTORIZADO'])->count();
        $this->assertGreaterThan(1, $total, 'Se esperaban múltiples autorizaciones FINALIZADO/AUTORIZADO en la BD de prueba.');

        $json = $this->auth()->get('/liquidaciones/autorizaciones/data?draw=1&start=0&length=10')
             ->assertStatus(200)
             ->json();

        $this->assertGreaterThan(1, $json['recordsTotal']);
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

    public function test_ajax_data_internaciones_devuelve_json_paginado(): void
    {
        // Igual patrón que autorizaciones: DataTable server-side vía AJAX en vez de
        // paginate() + ->links(), la tabla `internaciones` tiene miles de filas.
        $this->auth()->get('/liquidaciones/internaciones/data?draw=1&start=0&length=10')
             ->assertStatus(200)
             ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
    }

    public function test_ajax_data_internaciones_filtro_no_rompe(): void
    {
        $this->auth()->get('/liquidaciones/internaciones/data?draw=1&start=0&length=10&q=rosario')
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
