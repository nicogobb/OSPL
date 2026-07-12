<?php

namespace Tests\Feature\SaludMental;

use App\Models\Afiliado;
use App\Models\Autorizacion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SaludMentalTest extends TestCase
{
    use DatabaseTransactions;

    private function auth(): static
    {
        return $this->loginAs('saludmental');
    }

    private function makeAutorizacion(array $attrs = []): Autorizacion
    {
        $nroDoc = Afiliado::value('NRO_DOC') ?? '00000000';

        return Autorizacion::create(array_merge([
            'NRO_DOC'             => $nroDoc,
            'TITULO'              => 'Test',
            'ESTADO'              => 'PENDIENTE',
            'DESTINO'             => 'SALUD_MENTAL',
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

    public function test_home_muestra_pendientes(): void
    {
        $this->auth()->get('/saludmental/home')
             ->assertStatus(200)
             ->assertSee('Salud Mental');
    }

    public function test_listado_autorizaciones_solo_salud_mental(): void
    {
        $this->auth()->get('/saludmental/autorizaciones')
             ->assertStatus(200)
             ->assertSee('pendientes');
    }

    public function test_show_autorizacion_existente(): void
    {
        $aut = Autorizacion::where('DESTINO', 'SALUD_MENTAL')->first();

        if (!$aut) {
            $this->markTestSkipped('No hay autorizaciones de SALUD_MENTAL en la BD.');
        }

        $this->auth()->get("/saludmental/autorizaciones/{$aut->ID_DOCUMENTO}")
             ->assertStatus(200);
    }

    public function test_formulario_procesar_autorizacion_existente(): void
    {
        $aut = Autorizacion::whereIn('ESTADO', ['pendiente', 'PENDIENTE'])
            ->where('DESTINO', 'SALUD_MENTAL')
            ->first();

        if (!$aut) {
            $this->markTestSkipped('No hay autorizaciones pendientes de SALUD_MENTAL.');
        }

        $this->auth()->get("/saludmental/autorizaciones/{$aut->ID_DOCUMENTO}/editar")
             ->assertStatus(200)
             ->assertSee('Procesar');
    }

    public function test_autorizar_rechaza_con_accion_invalida(): void
    {
        $aut = Autorizacion::whereIn('ESTADO', ['pendiente', 'PENDIENTE'])
            ->where('DESTINO', 'SALUD_MENTAL')
            ->first();

        if (!$aut) {
            $this->markTestSkipped('No hay autorizaciones pendientes de SALUD_MENTAL.');
        }

        $this->auth()->put("/saludmental/autorizaciones/{$aut->ID_DOCUMENTO}", [
            '_method' => 'PUT',
            'accion'  => 'invalida',
        ])->assertRedirect()
          ->assertSessionHas('error');
    }

    public function test_rechazar_autorizacion(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $aut = $this->makeAutorizacion(['NRO_DOC' => $nroDoc]);

        $this->auth()->put("/saludmental/autorizaciones/{$aut->ID_DOCUMENTO}", [
            '_method'        => 'PUT',
            'accion'         => 'rechazar',
            'MOTIVO_RECHAZO' => 'No cumple criterios.',
        ])->assertRedirect('/saludmental/autorizaciones')
          ->assertSessionHas('success');

        $this->assertDatabaseHas('autorizaciones', [
            'ID_DOCUMENTO'   => $aut->ID_DOCUMENTO,
            'ESTADO'         => 'RECHAZADO',
            'MOTIVO_RECHAZO' => 'No cumple criterios.',
        ]);
    }

    public function test_evolucion_de_afiliado(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $this->auth()->get("/saludmental/evolucion/{$nroDoc}")
             ->assertStatus(200);
    }

    public function test_hc_de_afiliado(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $this->auth()->get("/saludmental/hc/{$nroDoc}")
             ->assertStatus(200)
             ->assertSee('Historia clínica');
    }

    public function test_hc_afiliado_inexistente_da_404(): void
    {
        $this->auth()->get('/saludmental/hc/00000000')
             ->assertStatus(404);
    }

    public function test_buscar_afiliado_muestra_formulario(): void
    {
        $this->auth()->get('/saludmental/afiliados')
             ->assertStatus(200)
             ->assertSee('Buscar Afiliado');
    }

    public function test_detalle_afiliado_linkea_a_hc_y_evolucion(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');

        if (!$nroDoc) {
            $this->markTestSkipped('No hay afiliados en la BD.');
        }

        $this->auth()->get("/saludmental/afiliados/{$nroDoc}")
             ->assertStatus(200)
             ->assertSee(route('saludmental.hc', $nroDoc))
             ->assertSee(route('saludmental.evolucion', $nroDoc));
    }

    public function test_detalle_afiliado_inexistente_da_404(): void
    {
        $this->auth()->get('/saludmental/afiliados/00000000')
             ->assertStatus(404);
    }

    public function test_rol_incorrecto_no_accede(): void
    {
        $this->loginAs('admin')
             ->get('/saludmental/home')
             ->assertStatus(403);
    }
}
