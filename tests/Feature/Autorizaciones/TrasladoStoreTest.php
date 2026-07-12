<?php

namespace Tests\Feature\Autorizaciones;

use App\Models\Traslado;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrasladoStoreTest extends TestCase
{
    use DatabaseTransactions;

    private function datosTraslado(): array
    {
        return [
            // DNI claramente ficticio: no debe coincidir con datos reales de la BD compartida.
            'NRO_DOC'         => '00000001',
            'APEYNOM'         => 'PACIENTE DE PRUEBA',
            'OBRA_SOCIAL'     => 'OSPL',
            'DESDE'           => 'Hospital A',
            'HASTA'           => 'Hospital B',
            'FECHA_TRASLADO'  => now()->format('Y-m-d'),
            'TIPO_AMBULANCIA' => 'BASICA',
            'CAMILLA'         => 'NO',
            'CON_ESPERA'      => 'NO',
            'CON_RETORNO'     => 'NO',
        ];
    }

    public function test_no_permite_cargar_traslado_sin_adjunto(): void
    {
        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->post('/autorizaciones/traslados', $this->datosTraslado())
             ->assertSessionHasErrors('archivos');

        $this->assertDatabaseMissing('traslados', ['NRO_DOC' => '00000001']);
    }

    public function test_carga_traslado_con_adjunto_queda_autorizado(): void
    {
        Storage::fake('tenant');

        $this->actingAs($this->makeUser(['role' => 'autorizaciones', 'APEYNOM' => 'Test Usuario']))
             ->post('/autorizaciones/traslados', array_merge($this->datosTraslado(), [
                 'archivos' => [UploadedFile::fake()->create('orden.pdf', 100, 'application/pdf')],
             ]))
             ->assertRedirect(route('autorizaciones.traslados'));

        $traslado = Traslado::where('NRO_DOC', '00000001')->latest('ID')->firstOrFail();

        $this->assertSame('AUTORIZADO', $traslado->ESTADO);
        $this->assertSame('Test Usuario', $traslado->AUDITOR);
        $this->assertNotEmpty($traslado->FECHA_AUTORIZADO);
        $this->assertGreaterThan(0, $traslado->tamanio);
        $this->assertStringContainsString('orden.pdf', $traslado->nombre_archivo);

        Storage::disk('tenant')->assertExists("autorizaciones/traslados/{$traslado->ID}");
    }

    public function test_carga_traslado_con_campos_opcionales_vacios_no_revienta(): void
    {
        // Simula lo que Laravel realmente recibe cuando el usuario deja campos opcionales
        // en blanco: ConvertEmptyStringsToNull los convierte a null antes de llegar al controller.
        Storage::fake('tenant');

        $datos = array_merge($this->datosTraslado(), [
            'PISO' => null, 'HABITACION' => null, 'CAMA' => null,
            'DESDE_LOCALIDAD' => null, 'HASTA_LOCALIDAD' => null, 'HORA_DESTINO' => null,
            'MOTIVO_TRASLADO' => null, 'DIAGNOSTICO' => null,
            'archivos' => [UploadedFile::fake()->create('orden.pdf', 100, 'application/pdf')],
        ]);

        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->post('/autorizaciones/traslados', $datos)
             ->assertRedirect(route('autorizaciones.traslados'));

        $this->assertDatabaseHas('traslados', ['NRO_DOC' => '00000001', 'ESTADO' => 'AUTORIZADO']);
    }

    public function test_pdf_de_traslado_se_genera(): void
    {
        $traslado = Traslado::create(array_merge($this->datosTraslado(), [
            'EMPRESA_SOLICITANTE' => 'Obra Social de Prueba',
            'SOLICITANTE'         => '',
            'USER_ID'             => '1',
            'USERNAME'            => 'test',
            'INICIALES'           => 'TU',
            'ESTADO'              => 'AUTORIZADO',
            'FECHA_ORDEN'         => now()->format('Y-m-d H:i:s'),
            'FECHA_AUTORIZADO'    => now()->format('Y-m-d'),
            'AUDITOR'             => 'Test Usuario',
            'MOTIVO_RECHAZO'      => '',
            'tamanio'             => 100,
            'tipo'                => 'TRASLADO',
            'nombre_archivo'      => 'orden.pdf',
            'PISO' => '', 'HABITACION' => '', 'CAMA' => '',
            'DESDE_LOCALIDAD' => '', 'HASTA_LOCALIDAD' => '', 'HORA_DESTINO' => '',
            'ESPECIFICAR_AMB' => '', 'MOTIVO_TRASLADO' => '', 'DIAGNOSTICO' => '',
            'MEDICO_SOLICITANTE' => '', 'MEDICO_RECEPTOR' => '', 'OBSERVACIONES' => '',
        ]));

        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->get("/pdf/traslado/{$traslado->ID}")
             ->assertStatus(200)
             ->assertHeader('content-type', 'application/pdf');
    }
}
