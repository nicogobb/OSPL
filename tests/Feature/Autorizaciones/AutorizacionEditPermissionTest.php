<?php

namespace Tests\Feature\Autorizaciones;

use App\Models\Autorizacion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AutorizacionEditPermissionTest extends TestCase
{
    use DatabaseTransactions;

    private function autorizacionDePrueba(): Autorizacion
    {
        return Autorizacion::create([
            'NRO_DOC'              => '12345678',
            'TITULO'               => 'LAB',
            'ESTADO'               => 'FINALIZADO',
            'FECHA_CARGA'          => now()->format('Y-m-d H:i:s'),
            'FECHA_ORDEN'          => now()->format('Y-m-d'),
            'FECHA_VENCIMIENTO'    => now()->addMonth()->format('Y-m-d'),
            'TIPO_GESTION'         => 'NUEVA',
            'FECHA_AUTORIZADO'     => now()->format('Y-m-d'),
            'AUDITOR'              => 'Test Usuario',
            'INICIALES'            => 'TU',
            'USER_ID'              => '9999',
            'USERNAME'             => 'test',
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
        ]);
    }

    public function test_usuario_sin_permiso_ve_pantalla_bloqueada_al_editar(): void
    {
        $aut = $this->autorizacionDePrueba();

        $this->actingAs($this->makeUser(['role' => 'autorizaciones', 'PUEDE_EDITAR_AUTORIZACIONES' => false]))
             ->get("/autorizaciones/{$aut->ID_DOCUMENTO}/editar")
             ->assertStatus(200)
             ->assertSee('Edición no disponible');
    }

    public function test_usuario_sin_permiso_no_puede_actualizar_via_post(): void
    {
        $aut = $this->autorizacionDePrueba();

        $this->actingAs($this->makeUser(['role' => 'autorizaciones', 'PUEDE_EDITAR_AUTORIZACIONES' => false]))
             ->put("/autorizaciones/{$aut->ID_DOCUMENTO}", ['TITULO' => 'RX'])
             ->assertStatus(403);

        $this->assertSame('LAB', $aut->fresh()->TITULO);
    }

    public function test_usuario_con_permiso_puede_editar(): void
    {
        $aut = $this->autorizacionDePrueba();

        $this->actingAs($this->makeUser(['role' => 'autorizaciones', 'PUEDE_EDITAR_AUTORIZACIONES' => true]))
             ->get("/autorizaciones/{$aut->ID_DOCUMENTO}/editar")
             ->assertStatus(200)
             ->assertDontSee('Edición no disponible');
    }

    public function test_usuario_con_permiso_puede_actualizar_via_post(): void
    {
        $aut = $this->autorizacionDePrueba();

        $this->actingAs($this->makeUser(['role' => 'autorizaciones', 'PUEDE_EDITAR_AUTORIZACIONES' => true]))
             ->put("/autorizaciones/{$aut->ID_DOCUMENTO}", ['TITULO' => 'RX'])
             ->assertRedirect(route('autorizaciones.show', $aut->ID_DOCUMENTO));

        $this->assertSame('RX', $aut->fresh()->TITULO);
    }

    // Regresión: OBSERVACIONES (y otras columnas NOT NULL sin default heredadas del dump legacy)
    // llegaban como null por ConvertEmptyStringsToNull cuando el campo del form se dejaba vacío,
    // y el update() tiraba 500 (Integrity constraint violation) antes de normalizar null -> ''.
    public function test_dejar_observaciones_vacio_no_rompe_el_update(): void
    {
        $aut = $this->autorizacionDePrueba();

        $this->actingAs($this->makeUser(['role' => 'autorizaciones', 'PUEDE_EDITAR_AUTORIZACIONES' => true]))
             ->put("/autorizaciones/{$aut->ID_DOCUMENTO}", [
                 'TITULO'             => 'RX',
                 'OBSERVACIONES'      => '',
                 'DIAGNOSTICO'        => '',
                 'FECHA_ORDEN'        => $aut->FECHA_ORDEN,
                 'FECHA_VENCIMIENTO'  => $aut->FECHA_VENCIMIENTO,
             ])
             ->assertRedirect(route('autorizaciones.show', $aut->ID_DOCUMENTO));

        $this->assertSame('', $aut->fresh()->OBSERVACIONES);
    }
}
