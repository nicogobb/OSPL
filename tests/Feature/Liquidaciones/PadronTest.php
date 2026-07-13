<?php

namespace Tests\Feature\Liquidaciones;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PadronTest extends TestCase
{
    use DatabaseTransactions;

    public function test_sin_dni_muestra_formulario_sin_buscar(): void
    {
        $this->loginAs('liquidaciones')->get('/liquidaciones/padron')
             ->assertStatus(200)
             ->assertSee('Buscar en Padrones');
    }

    public function test_dni_sin_actividad_no_rompe(): void
    {
        $this->loginAs('liquidaciones')->get('/liquidaciones/padron?dni=00000000')
             ->assertStatus(200)
             ->assertSee('Sin actividad registrada');
    }

    public function test_dni_con_actividad_muestra_los_periodos(): void
    {
        DB::table('padron_historico')->insert([
            ['PERIODO' => '202401', 'NRO_DOC' => '12345678', 'NOMBRE' => 'Juan Perez', 'PRESTADOR' => 'Clinica Test'],
            ['PERIODO' => '202402', 'NRO_DOC' => '12345678', 'NOMBRE' => 'Juan Perez', 'PRESTADOR' => 'Clinica Test'],
        ]);

        $this->loginAs('liquidaciones')->get('/liquidaciones/padron?dni=12345678')
             ->assertStatus(200)
             ->assertSee('2024/01')
             ->assertSee('2024/02')
             ->assertSee('Juan Perez');
    }
}
