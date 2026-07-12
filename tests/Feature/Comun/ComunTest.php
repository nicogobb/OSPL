<?php

namespace Tests\Feature\Comun;

use App\Models\Afiliado;
use App\Models\Autorizacion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ComunTest extends TestCase
{
    use DatabaseTransactions;

    private function auth(): static
    {
        return $this->loginAs('comun');
    }

    private function makeAutorizacion(array $attrs = []): Autorizacion
    {
        $nroDoc = Afiliado::value('NRO_DOC') ?? '00000000';

        return Autorizacion::create(array_merge([
            'NRO_DOC'             => $nroDoc,
            'TITULO'              => 'Test',
            'ESTADO'              => 'FINALIZADO',
            'DESTINO'             => 'DEPARTAMENTO_MEDICO',
            'TIPO_GESTION'        => 'PROGRAMADA',
            'FECHA_CARGA'         => now()->format('Y-m-d'),
            'FECHA_ORDEN'         => now()->format('Y-m-d'),
            'FECHA_VENCIMIENTO'   => '',
            'FECHA_AUTORIZADO'    => '',
            'AUDITOR'             => '',
            'INICIALES'           => '',
            'PRESTADOR'           => '',
            'IMPRESO'             => 'NO',
            'DIAGNOSTICO'         => '',
            'PROFESIONAL'         => '',
            'MOTIVO_RECHAZO'      => '',
            'USER_RECHAZO'        => '',
            'DESCRIPCION'         => '',
            'ESPECIFICACION'      => '',
            'ESPECIFICACION_PREST'=> '',
            'OBSERVACIONES'       => '',
            'URGENTE'             => 'NO',
            'ORIGEN'              => '',
            'USERNAME'            => 'test',
            'USER_ID'             => '9999',
        ], $attrs));
    }

    public function test_home_accesible(): void
    {
        $this->auth()->get('/comun/home')
             ->assertStatus(200)
             ->assertSee('Buscar afiliado');
    }

    public function test_busqueda_sin_termino_muestra_formulario(): void
    {
        $this->auth()->get('/comun/afiliados')
             ->assertStatus(200)
             ->assertSee('Buscar afiliado');
    }

    public function test_busqueda_con_termino_corto_no_busca(): void
    {
        $this->auth()->get('/comun/afiliados?q=a')
             ->assertStatus(200)
             ->assertSee('al menos 2 caracteres');
    }

    public function test_busqueda_por_dni(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $termino = substr((string) $nroDoc, 0, 4);

        $this->auth()->get("/comun/afiliados?q={$termino}")
             ->assertStatus(200);
    }

    public function test_detalles_afiliado_titular(): void
    {
        $titular = Afiliado::where('PARENTESCO', 'TITULAR')
            ->whereNotNull('CUIL_TITULAR')
            ->first();

        if (!$titular) {
            $this->markTestSkipped('No hay titulares con CUIL en la BD.');
        }

        $this->auth()->get("/comun/afiliados/{$titular->CUIL_TITULAR}")
             ->assertStatus(200)
             ->assertSee($titular->APELLIDO_NOMBRE);
    }

    public function test_detalles_cuil_inexistente_da_404(): void
    {
        $this->auth()->get('/comun/afiliados/00000000000')
             ->assertStatus(404);
    }

    public function test_autorizaciones_de_afiliado(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $this->auth()->get("/comun/afiliados/{$nroDoc}/autorizaciones")
             ->assertStatus(200);
    }

    public function test_hc_de_afiliado(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $this->auth()->get("/comun/afiliados/{$nroDoc}/hc")
             ->assertStatus(200)
             ->assertSee('Historia clínica');
    }

    public function test_verificar_padron_muestra_formulario(): void
    {
        $this->auth()->get('/comun/verificar')
             ->assertStatus(200)
             ->assertSee('Verificar afiliado');
    }

    public function test_verificar_padron_dni_existente(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $this->auth()->post('/comun/verificar', ['nro_doc' => $nroDoc])
             ->assertStatus(200)
             ->assertSee('encontrado en el padrón');
    }

    public function test_verificar_padron_dni_inexistente(): void
    {
        $this->auth()->post('/comun/verificar', ['nro_doc' => '00000001'])
             ->assertStatus(200)
             ->assertSee('no se encuentra');
    }

    public function test_invalidar_autorizacion_propia(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $aut = $this->makeAutorizacion(['NRO_DOC' => $nroDoc, 'USERNAME' => 'test']);

        $this->auth()->post("/comun/autorizaciones/{$aut->ID_DOCUMENTO}/invalidar", [
            'motivo_invalidacion' => 'Error en carga.',
        ])->assertRedirect()
          ->assertSessionHas('success');

        $this->assertDatabaseHas('autorizaciones', [
            'ID_DOCUMENTO' => $aut->ID_DOCUMENTO,
            'ESTADO'       => 'INVALIDADA',
        ]);
    }

    public function test_no_puede_invalidar_autorizacion_ajena(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $aut = $this->makeAutorizacion(['NRO_DOC' => $nroDoc, 'USERNAME' => 'otro_usuario']);

        $this->auth()->post("/comun/autorizaciones/{$aut->ID_DOCUMENTO}/invalidar", [
            'motivo_invalidacion' => 'intento no autorizado',
        ])->assertStatus(403);
    }

    public function test_rol_incorrecto_no_accede(): void
    {
        $this->loginAs('admin')
             ->get('/comun/home')
             ->assertStatus(403);
    }
}
