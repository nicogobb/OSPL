<?php

namespace Tests\Unit;

use App\Models\Autorizacion;
use Illuminate\Database\Eloquent\Builder;
use Tests\TestCase;

class AutorizacionTest extends TestCase
{
    public function test_scope_pendientes_filtra_por_estado(): void
    {
        $query = Autorizacion::pendientes();
        $this->assertInstanceOf(Builder::class, $query);
        $this->assertStringContainsString('pendiente', $query->toRawSql());
    }

    public function test_scope_autorizadas_filtra_por_estado(): void
    {
        $query = Autorizacion::autorizadas();
        $sql = $query->toRawSql();
        $this->assertStringContainsString('FINALIZADO', $sql);
        $this->assertStringContainsString('AUTORIZADO', $sql);
    }

    public function test_tabla_correcta(): void
    {
        $this->assertEquals('autorizaciones', (new Autorizacion())->getTable());
        $this->assertEquals('ID_DOCUMENTO', (new Autorizacion())->getKeyName());
    }
}
