<?php

namespace Tests\Feature\Auditoria;

use App\Models\AutUrgente;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UrgenteStoreTest extends TestCase
{
    use DatabaseTransactions;

    private function datosUrgente(): array
    {
        return [
            'NRO_DOC'          => '12345678',
            'APELLIDO_NOMBRE'  => 'PACIENTE DE PRUEBA',
            'TITULO'           => 'LAB',
            'DIAGNOSTICO'      => null,
            'PRESTADOR'        => null,
            'DESCRIPCION'      => null,
            'FECHA_ORDEN'      => now()->format('Y-m-d'),
            'OBSERVACIONES'    => null,
            'TIPO_GESTION'     => 'URGENTE',
            'FECHA_VENCIMIENTO'=> null,
        ];
    }

    public function test_no_permite_cargar_urgente_sin_adjunto(): void
    {
        $this->actingAs($this->makeUser(['role' => 'auditoria']))
             ->post('/auditoria/urgentes', $this->datosUrgente())
             ->assertSessionHasErrors('archivos');

        $this->assertDatabaseMissing('aut_urgentes', ['NRO_DOC' => '12345678']);
    }

    public function test_carga_urgente_con_adjunto_queda_finalizada(): void
    {
        // Replica el bug real: campos opcionales vacíos y el hidden de FECHA_VENCIMIENTO
        // llegan como null (ConvertEmptyStringsToNull) — no debe reventar.
        Storage::fake('tenant');

        $this->actingAs($this->makeUser(['role' => 'auditoria', 'APEYNOM' => 'Test Usuario']))
             ->post('/auditoria/urgentes', array_merge($this->datosUrgente(), [
                 'archivos' => [UploadedFile::fake()->create('orden.pdf', 100, 'application/pdf')],
             ]))
             ->assertRedirect(route('auditoria.urgentes'));

        $urgente = AutUrgente::where('NRO_DOC', '12345678')->latest('ID_DOCUMENTO')->firstOrFail();

        $this->assertNotEmpty($urgente->FECHA_VENCIMIENTO);
        // Igual que autorizaciones/traslados: queda autoaprobada al cargarla (legacy: ESTADO='FINALIZADO').
        $this->assertSame('FINALIZADO', $urgente->ESTADO);
        $this->assertSame('Test Usuario', $urgente->AUDITOR);
        $this->assertNotEmpty($urgente->FECHA_AUTORIZADO);
        $this->assertSame('SI', $urgente->URGENTE);

        Storage::disk('tenant')->assertExists("autorizaciones/urgentes/{$urgente->ID_DOCUMENTO}");
    }
}
