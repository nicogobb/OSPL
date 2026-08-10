<?php

namespace Tests\Feature\Auditoria;

use App\Mail\AutorizacionAprobada;
use App\Mail\AutorizacionRechazada;
use App\Models\Autorizacion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AutorizacionReviewTest extends TestCase
{
    use DatabaseTransactions;

    private function pendienteDePrueba(array $overrides = []): Autorizacion
    {
        return Autorizacion::create(array_merge([
            'NRO_DOC'              => '00000003',
            'TITULO'               => 'LAB',
            'ESTADO'               => 'PENDIENTE',
            'FECHA_CARGA'          => now()->format('Y-m-d H:i:s'),
            'FECHA_ORDEN'          => now()->format('Y-m-d'),
            'FECHA_VENCIMIENTO'    => now()->addMonth()->format('Y-m-d'),
            'TIPO_GESTION'         => 'NUEVA',
            'FECHA_AUTORIZADO'     => '',
            'AUDITOR'              => '',
            'INICIALES'            => 'TU',
            'USER_ID'              => '9999',
            'USERNAME'             => 'quien.carga',
            'ORIGEN'               => '',
            'DESTINO'              => 'DEPARTAMENTO_MEDICO',
            'PRESTADOR'            => 'Prestador de prueba',
            'IMPRESO'              => 'NO',
            'DIAGNOSTICO'          => '',
            'PROFESIONAL'          => '',
            'MOTIVO_RECHAZO'       => '',
            'USER_RECHAZO'         => '',
            'ESPECIFICACION'       => '',
            'ESPECIFICACION_PREST' => '',
            'OBSERVACIONES'        => '',
            'URGENTE'              => 'NO',
        ], $overrides));
    }

    private function auth(): static
    {
        return $this->actingAs($this->makeUser(['role' => 'auditoria']));
    }

    public function test_listado_muestra_pendientes_comunes(): void
    {
        $aut = $this->pendienteDePrueba();

        $this->auth()->get('/auditoria/autorizaciones')
             ->assertStatus(200)
             ->assertSee($aut->NRO_DOC);
    }

    public function test_listado_excluye_las_de_salud_mental(): void
    {
        $general     = $this->pendienteDePrueba(['NRO_DOC' => '00000003']);
        $saludMental = $this->pendienteDePrueba(['NRO_DOC' => '00000004', 'DESTINO' => 'SALUD_MENTAL']);

        $response = $this->auth()->get('/auditoria/autorizaciones')->assertStatus(200);

        $response->assertSee($general->NRO_DOC);
        $response->assertDontSee($saludMental->NRO_DOC);
    }

    public function test_aprobar_finaliza_y_manda_mail(): void
    {
        Mail::fake();
        $aut = $this->pendienteDePrueba();

        $this->auth()
             ->post("/auditoria/autorizaciones/{$aut->ID_DOCUMENTO}/aprobar")
             ->assertRedirect(route('auditoria.autorizaciones'));

        $aut->refresh();
        $this->assertSame('FINALIZADO', $aut->ESTADO);
        $this->assertNotSame('', $aut->AUDITOR);
        $this->assertNotSame('', $aut->FECHA_AUTORIZADO);
        Mail::assertSent(AutorizacionAprobada::class);
    }

    public function test_no_permite_aprobar_dos_veces(): void
    {
        Mail::fake();
        $aut = $this->pendienteDePrueba(['ESTADO' => 'FINALIZADO']);

        $this->auth()
             ->post("/auditoria/autorizaciones/{$aut->ID_DOCUMENTO}/aprobar")
             ->assertRedirect();

        Mail::assertNotSent(AutorizacionAprobada::class);
    }

    public function test_no_permite_aprobar_una_de_salud_mental_desde_aca(): void
    {
        Mail::fake();
        $aut = $this->pendienteDePrueba(['DESTINO' => 'SALUD_MENTAL']);

        $this->auth()->post("/auditoria/autorizaciones/{$aut->ID_DOCUMENTO}/aprobar");

        $this->assertSame('PENDIENTE', $aut->fresh()->ESTADO);
        Mail::assertNotSent(AutorizacionAprobada::class);
    }

    public function test_invalidar_rechaza_y_manda_mail(): void
    {
        Mail::fake();
        $aut = $this->pendienteDePrueba();

        $this->auth()
             ->post("/auditoria/autorizaciones/{$aut->ID_DOCUMENTO}/invalidar", ['motivo' => 'Datos incompletos'])
             ->assertRedirect(route('auditoria.autorizaciones'));

        $aut->refresh();
        $this->assertSame('INVALIDADA', $aut->ESTADO);
        $this->assertSame('Datos incompletos', $aut->MOTIVO_RECHAZO);
        Mail::assertSent(AutorizacionRechazada::class);
    }

    public function test_rol_incorrecto_no_puede_acceder(): void
    {
        $aut = $this->pendienteDePrueba();

        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->get('/auditoria/autorizaciones')
             ->assertStatus(403);

        $this->actingAs($this->makeUser(['role' => 'autorizaciones']))
             ->post("/auditoria/autorizaciones/{$aut->ID_DOCUMENTO}/aprobar")
             ->assertStatus(403);
    }
}
