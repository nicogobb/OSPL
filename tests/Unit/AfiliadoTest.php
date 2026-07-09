<?php

namespace Tests\Unit;

use App\Models\Afiliado;
use Illuminate\Database\Eloquent\Builder;
use Tests\TestCase;

class AfiliadoTest extends TestCase
{
    public function test_scope_buscar_genera_where_correcto(): void
    {
        $sql = Afiliado::buscar('garcia')->toRawSql();
        $this->assertStringContainsString('garcia', $sql);
        $this->assertStringContainsString('APELLIDO_NOMBRE', $sql);
    }

    public function test_tabla_y_clave_primaria_correctas(): void
    {
        $a = new Afiliado();
        $this->assertEquals('afiliados', $a->getTable());
        $this->assertEquals('NRO_DOC', $a->getKeyName());
        $this->assertFalse($a->incrementing);
    }

    public function test_relacion_autorizaciones_existe(): void
    {
        $afiliado = new Afiliado(['NRO_DOC' => '12345678']);
        $relation = $afiliado->autorizaciones();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
    }
}
