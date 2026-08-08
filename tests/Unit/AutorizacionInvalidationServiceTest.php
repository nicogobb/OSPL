<?php

namespace Tests\Unit;

use App\Mail\AutorizacionRechazada;
use App\Models\Autorizacion;
use App\Services\AutorizacionInvalidationService;
use App\Services\RecordService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AutorizacionInvalidationServiceTest extends TestCase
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

    public function test_invalida_una_autorizacion_vigente(): void
    {
        Mail::fake();
        Auth::login($this->makeUser(['username' => 'quien.invalida']));

        $aut = $this->autorizacionDePrueba();
        $service = app(AutorizacionInvalidationService::class);

        $resultado = $service->invalidar($aut, 'Cargada por error');

        $this->assertTrue($resultado);
        $aut->refresh();
        $this->assertSame('INVALIDADA', $aut->ESTADO);
        $this->assertSame('Cargada por error', $aut->MOTIVO_RECHAZO);
        $this->assertSame('quien.invalida', $aut->USER_RECHAZO);
        Mail::assertSent(AutorizacionRechazada::class);
    }

    public function test_no_permite_invalidar_dos_veces(): void
    {
        Mail::fake();
        Auth::login($this->makeUser());

        $aut = $this->autorizacionDePrueba(['ESTADO' => 'INVALIDADA']);
        $service = app(AutorizacionInvalidationService::class);

        $resultado = $service->invalidar($aut, 'Segundo intento');

        $this->assertFalse($resultado);
        $this->assertSame('', $aut->fresh()->MOTIVO_RECHAZO);
        Mail::assertNotSent(AutorizacionRechazada::class);
    }

    public function test_no_permite_invalidar_un_rechazado(): void
    {
        Auth::login($this->makeUser());
        $aut = $this->autorizacionDePrueba(['ESTADO' => 'RECHAZADO']);

        $resultado = app(AutorizacionInvalidationService::class)->invalidar($aut, 'motivo');

        $this->assertFalse($resultado);
    }
}
