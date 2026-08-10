<?php

namespace Tests\Feature\Autorizaciones;

use App\Mail\AutorizacionCreada;
use App\Models\Autorizacion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AutorizacionStoreTest extends TestCase
{
    use DatabaseTransactions;

    private function datosAutorizacion(): array
    {
        return [
            // DNI claramente ficticio: no debe coincidir con datos reales de la BD compartida.
            'NRO_DOC'           => '00000002',
            'TITULO'            => 'Consulta de prueba',
            'TIPO_GESTION'      => 'NUEVA',
            'FECHA_ORDEN'       => now()->format('Y-m-d'),
            'FECHA_VENCIMIENTO' => now()->addMonth()->format('Y-m-d'),
            'PRESTADOR'         => 'Prestador de prueba',
        ];
    }

    public function test_cargar_una_autorizacion_la_deja_pendiente_no_autoaprobada(): void
    {
        Mail::fake();

        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->post('/autorizaciones/nueva', $this->datosAutorizacion())
             ->assertRedirect();

        $aut = Autorizacion::where('NRO_DOC', '00000002')->latest('ID_DOCUMENTO')->first();

        $this->assertNotNull($aut);
        $this->assertSame('PENDIENTE', $aut->ESTADO, 'Ya no se autoaprueba al cargar — queda pendiente de auditoría.');
        $this->assertSame('', $aut->AUDITOR, 'El auditor se completa recién al aprobar, no al cargar.');
        Mail::assertSent(AutorizacionCreada::class);
    }
}
