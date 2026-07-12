<?php

namespace Tests\Feature\Auditoria;

use App\Models\Prestacion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UrgenteCreateTest extends TestCase
{
    use DatabaseTransactions;

    public function test_form_nueva_urgente_sugiere_prestaciones_en_titulo(): void
    {
        $prestacion = Prestacion::first();
        if (!$prestacion) {
            $this->markTestSkipped('No hay prestaciones cargadas en la BD.');
        }

        $this->actingAs($this->makeUser(['role' => 'auditoria']))
             ->get('/auditoria/urgentes/nueva')
             ->assertStatus(200)
             ->assertSee('list="prestacionesList"', false)
             ->assertSee($prestacion->DETALLE);
    }
}
