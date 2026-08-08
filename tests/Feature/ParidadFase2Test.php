<?php

namespace Tests\Feature;

use App\Models\Afiliado;
use App\Models\AutUrgente;
use App\Models\Autorizacion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ParidadFase2Test extends TestCase
{
    use DatabaseTransactions;

    private function autorizacionDePrueba(array $overrides = []): Autorizacion
    {
        return Autorizacion::create(array_merge([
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
        ], $overrides));
    }

    // --- Admin: historia clínica ---

    public function test_admin_ve_hc_de_afiliado_existente(): void
    {
        $id = Afiliado::value('id');
        if (!$id) $this->markTestSkipped('No hay afiliados en la BD.');

        $this->loginAs('admin')->get("/admin/afiliados/{$id}/hc")
             ->assertStatus(200)
             ->assertSee('Historia clínica');
    }

    public function test_admin_carga_hc_con_observaciones(): void
    {
        $id = Afiliado::value('id');
        $nroDoc = Afiliado::where('id', $id)->value('NRO_DOC');
        if (!$id) $this->markTestSkipped('No hay afiliados en la BD.');

        $this->loginAs('admin')->post("/admin/afiliados/{$id}/hc", [
            'observaciones' => 'Nota de prueba',
        ])->assertRedirect(route('admin.afiliados.hc', $id));

        $this->assertDatabaseHas('historia_clinica', ['NRO_DOC' => $nroDoc, 'OBSERVACIONES' => 'Nota de prueba']);
    }

    // --- Liquidaciones: afiliados + invalidar ---

    public function test_liquidaciones_busca_y_ve_afiliado(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');
        if (!$nroDoc) $this->markTestSkipped('No hay afiliados en la BD.');

        $this->loginAs('liquidaciones')->get('/liquidaciones/afiliados?q=' . $nroDoc)
             ->assertStatus(200);

        $this->loginAs('liquidaciones')->get("/liquidaciones/afiliados/{$nroDoc}")
             ->assertStatus(200);

        $this->loginAs('liquidaciones')->get("/liquidaciones/afiliados/{$nroDoc}/hc")
             ->assertStatus(200);
    }

    public function test_liquidaciones_invalida_autorizacion(): void
    {
        $aut = $this->autorizacionDePrueba();

        $this->loginAs('liquidaciones')
             ->post("/liquidaciones/autorizaciones/{$aut->ID_DOCUMENTO}/invalidar", ['motivo' => 'Error de carga'])
             ->assertRedirect();

        $aut->refresh();
        $this->assertSame('INVALIDADA', $aut->ESTADO);
        $this->assertSame('Error de carga', $aut->MOTIVO_RECHAZO);
    }

    // --- Recupero: HC + invalidar ---

    public function test_recupero_ve_hc_de_afiliado(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');
        if (!$nroDoc) $this->markTestSkipped('No hay afiliados en la BD.');

        $this->loginAs('recupero')->get("/recupero/afiliados/{$nroDoc}/hc")
             ->assertStatus(200);
    }

    public function test_recupero_invalida_autorizacion(): void
    {
        $aut = $this->autorizacionDePrueba();

        $this->loginAs('recupero')
             ->post("/recupero/autorizaciones/{$aut->ID_DOCUMENTO}/invalidar", ['motivo' => 'Duplicada'])
             ->assertRedirect();

        $this->assertSame('INVALIDADA', $aut->fresh()->ESTADO);
    }

    // --- SaludMental: invalidar (distinto de rechazar) ---

    public function test_saludmental_invalida_autorizacion(): void
    {
        $aut = $this->autorizacionDePrueba(['DESTINO' => 'SALUD_MENTAL']);

        $this->loginAs('saludmental')
             ->post("/saludmental/autorizaciones/{$aut->ID_DOCUMENTO}/invalidar", ['motivo' => 'Cargada por error'])
             ->assertRedirect();

        $this->assertSame('INVALIDADA', $aut->fresh()->ESTADO);
    }

    // --- Auditoria: afiliados (index/show/edit/update/hc) ---

    public function test_auditoria_busca_y_ve_afiliado(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');
        if (!$nroDoc) $this->markTestSkipped('No hay afiliados en la BD.');

        $this->loginAs('auditoria')->get('/auditoria/afiliados')->assertStatus(200);
        $this->loginAs('auditoria')->get("/auditoria/afiliados/{$nroDoc}")->assertStatus(200);
        $this->loginAs('auditoria')->get("/auditoria/afiliados/{$nroDoc}/hc")->assertStatus(200);
    }

    public function test_auditoria_edita_datos_de_afiliado(): void
    {
        $nroDoc = Afiliado::value('NRO_DOC');
        if (!$nroDoc) $this->markTestSkipped('No hay afiliados en la BD.');

        $this->loginAs('auditoria')->get("/auditoria/afiliados/{$nroDoc}/editar")->assertStatus(200);

        $this->loginAs('auditoria')
             ->put("/auditoria/afiliados/{$nroDoc}", ['TELEFONO' => '3777123456'])
             ->assertRedirect(route('auditoria.afiliados.show', $nroDoc));

        $this->assertDatabaseHas('afiliados', ['NRO_DOC' => $nroDoc, 'TELEFONO' => '3777123456']);
    }

    // --- Auditoria: editar urgente ya cargada (gateado por permiso) ---

    private function urgenteDePrueba(): AutUrgente
    {
        return AutUrgente::create([
            'TITULO' => 'LAB', 'DESCRIPCION' => '', 'NRO_DOC' => '12345678',
            'APELLIDO_NOMBRE' => 'Paciente Prueba', 'FECHA_CARGA' => now()->format('d/m/Y H:i'),
            'FECHA_ORDEN' => now()->format('Y-m-d'), 'FECHA_VENCIMIENTO' => now()->addMonth()->format('Y-m-d'),
            'TIPO_GESTION' => 'URGENTE', 'FECHA_AUTORIZADO' => now()->format('Y-m-d'),
            'AUDITOR' => 'Test Usuario', 'INICIALES' => 'TU', 'USER_ID' => '9999', 'USERNAME' => 'test',
            'ORIGEN' => '', 'DESTINO' => 'DEPARTAMENTO_MEDICO', 'PRESTADOR' => 'Prestador de prueba',
            'IMPRESO' => 'NO', 'DIAGNOSTICO' => '', 'PROFESIONAL' => '', 'MOTIVO_RECHAZO' => '',
            'USER_RECHAZO' => '', 'ESPECIFICACION' => '', 'ESPECIFICACION_PREST' => '',
            'OBSERVACIONES' => '', 'URGENTE' => 'SI', 'ESTADO' => 'FINALIZADO',
        ]);
    }

    public function test_usuario_sin_permiso_ve_pantalla_bloqueada_al_editar_urgente(): void
    {
        $urgente = $this->urgenteDePrueba();

        $this->actingAs($this->makeUser(['role' => 'auditoria', 'PUEDE_EDITAR_AUTORIZACIONES' => false]))
             ->get("/auditoria/urgentes/{$urgente->ID_DOCUMENTO}/editar")
             ->assertStatus(200)
             ->assertSee('Edición no disponible');
    }

    public function test_usuario_con_permiso_edita_urgente_y_se_refinaliza(): void
    {
        $urgente = $this->urgenteDePrueba();

        $this->actingAs($this->makeUser(['role' => 'auditoria', 'PUEDE_EDITAR_AUTORIZACIONES' => true, 'APEYNOM' => 'Editor Test']))
             ->put("/auditoria/urgentes/{$urgente->ID_DOCUMENTO}", ['TITULO' => 'RX'])
             ->assertRedirect(route('auditoria.urgentes.show', $urgente->ID_DOCUMENTO));

        $urgente->refresh();
        $this->assertSame('RX', $urgente->TITULO);
        $this->assertSame('FINALIZADO', $urgente->ESTADO);
        $this->assertSame('Editor Test', $urgente->AUDITOR);
    }
}
