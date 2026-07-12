<?php

namespace Tests\Feature\Autorizaciones;

use App\Models\Traslado;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TrasladoRoutingTest extends TestCase
{
    use DatabaseTransactions;

    // /autorizaciones/traslados debe ir a TrasladoController@index, no ser capturada
    // por la ruta /autorizaciones/{id} (que intentaría buscar una autorización con ese "id").
    public function test_listado_de_traslados_no_da_404(): void
    {
        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->get('/autorizaciones/traslados')
             ->assertStatus(200);
    }

    public function test_form_nuevo_traslado_no_da_404(): void
    {
        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->get('/autorizaciones/traslados/nuevo')
             ->assertStatus(200);
    }

    public function test_detalle_de_traslado_muestra_boton_pdf(): void
    {
        $traslado = Traslado::create([
            'NRO_DOC' => '00000002', 'APEYNOM' => 'PACIENTE DE PRUEBA',
            'OBRA_SOCIAL' => '', 'EMPRESA_SOLICITANTE' => '', 'SOLICITANTE' => '',
            'PISO' => '', 'HABITACION' => '', 'CAMA' => '',
            'DESDE' => '', 'DESDE_LOCALIDAD' => '', 'HASTA' => '', 'HASTA_LOCALIDAD' => '',
            'FECHA_TRASLADO' => '', 'HORA_DESTINO' => '', 'TIPO_AMBULANCIA' => '', 'ESPECIFICAR_AMB' => '',
            'MOTIVO_TRASLADO' => '', 'DIAGNOSTICO' => '', 'CAMILLA' => 'NO', 'CON_ESPERA' => 'NO', 'CON_RETORNO' => 'NO',
            'MEDICO_SOLICITANTE' => '', 'MEDICO_RECEPTOR' => '', 'OBSERVACIONES' => '',
            'FECHA_ORDEN' => now()->format('Y-m-d H:i:s'), 'USER_ID' => '1', 'USERNAME' => 'test',
            'ESTADO' => 'AUTORIZADO', 'FECHA_AUTORIZADO' => now()->format('Y-m-d'),
            'AUDITOR' => 'Test Usuario', 'INICIALES' => 'TU', 'MOTIVO_RECHAZO' => '',
            'tamanio' => 0, 'tipo' => 'TRASLADO', 'nombre_archivo' => '',
        ]);

        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->get("/autorizaciones/traslados/{$traslado->ID}")
             ->assertStatus(200)
             ->assertSee(route('pdf.traslado', $traslado->ID));
    }
}
