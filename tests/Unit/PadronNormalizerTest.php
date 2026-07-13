<?php

namespace Tests\Unit;

use App\Support\PadronNormalizer;
use Tests\TestCase;

class PadronNormalizerTest extends TestCase
{
    public function test_anio_viejo_usa_apeynom_y_prestador(): void
    {
        $fila = ['NRO_DOC' => '12345678', 'APEYNOM' => 'Perez Juan', 'PRESTADOR' => 'Clinica Vieja'];

        $resultado = PadronNormalizer::normalizar('202006', 2020, $fila);

        $this->assertSame([
            'PERIODO'   => '202006',
            'NRO_DOC'   => '12345678',
            'NOMBRE'    => 'Perez Juan',
            'PRESTADOR' => 'Clinica Vieja',
        ], $resultado);
    }

    public function test_anio_nuevo_usa_apellido_nombre_y_nombre_mas_apellido(): void
    {
        $fila = [
            'NRO_DOC' => '87654321', 'APELLIDO_NOMBRE' => 'Gomez Ana',
            'NOMBRE' => 'Dr.', 'APELLIDO' => 'Rodriguez', 'PRESTACION' => 'Consulta',
        ];

        $resultado = PadronNormalizer::normalizar('202301', 2023, $fila);

        $this->assertSame('202301', $resultado['PERIODO']);
        $this->assertSame('87654321', $resultado['NRO_DOC']);
        $this->assertSame('Gomez Ana', $resultado['NOMBRE']);
        $this->assertSame('Dr. Rodriguez', $resultado['PRESTADOR']);
    }

    public function test_anio_nuevo_sin_nombre_ni_apellido_cae_a_prestacion(): void
    {
        $fila = ['NRO_DOC' => '11111111', 'APELLIDO_NOMBRE' => 'Sola Marta', 'PRESTACION' => 'Radiografia'];

        $resultado = PadronNormalizer::normalizar('202305', 2023, $fila);

        $this->assertSame('Radiografia', $resultado['PRESTADOR']);
    }

    public function test_campos_faltantes_devuelven_vacio_en_vez_de_error(): void
    {
        $resultado = PadronNormalizer::normalizar('201912', 2019, ['NRO_DOC' => '99999999']);

        $this->assertSame('', $resultado['NOMBRE']);
        $this->assertSame('', $resultado['PRESTADOR']);
    }
}
