<?php

namespace Tests\Feature;

use App\Models\Internacion;
use App\Models\Medicacion;
use App\Models\Patologia;
use App\Models\Turno;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ParidadFase3Test extends TestCase
{
    use DatabaseTransactions;

    private function auth(): static
    {
        return $this->loginAs('autorizaciones');
    }

    // --- Internaciones ---

    public function test_no_permite_cargar_internacion_sin_adjunto(): void
    {
        $this->auth()->post('/autorizaciones/internaciones', [
            'NRO_DOC' => '12345678', 'PRESTACION' => 'Cirugía',
        ])->assertSessionHasErrors('archivos');
    }

    public function test_carga_internacion_con_adjunto(): void
    {
        Storage::fake('tenant');

        $this->auth()->post('/autorizaciones/internaciones', [
            'NRO_DOC' => '12345678', 'PRESTACION' => 'Cirugía', 'OBSERVACIONES' => 'Urgente',
            'archivos' => [UploadedFile::fake()->create('orden.pdf', 100, 'application/pdf')],
        ])->assertRedirect(route('autorizaciones.home'));

        $internacion = Internacion::where('NRO_DOC', '12345678')->latest('ID')->firstOrFail();
        Storage::disk('tenant')->assertExists("autorizaciones/internacion/{$internacion->ID}");
    }

    // --- Medicación ---

    public function test_no_permite_cargar_medicacion_sin_adjunto(): void
    {
        $this->auth()->post('/autorizaciones/medicacion', [
            'NRO_DOC' => '12345678', 'LOCALIDAD' => 'Posadas',
        ])->assertSessionHasErrors('archivos');
    }

    public function test_carga_y_finaliza_medicacion(): void
    {
        Storage::fake('tenant');

        $this->auth()->post('/autorizaciones/medicacion', [
            'NRO_DOC' => '12345678', 'LOCALIDAD' => 'Posadas',
            'archivos' => [UploadedFile::fake()->create('receta.pdf', 100, 'application/pdf')],
        ])->assertRedirect(route('autorizaciones.medicacion'));

        $medicacion = Medicacion::where('NRO_DOC', '12345678')->latest('ID')->firstOrFail();
        $this->assertSame('PENDIENTE', $medicacion->ESTADO);
        $this->assertSame('', $medicacion->FECHA_AUTORIZADO);

        $this->auth()->post("/autorizaciones/medicacion/{$medicacion->ID}/finalizar")
             ->assertRedirect();

        $medicacion->refresh();
        $this->assertSame('AUTORIZADO', $medicacion->ESTADO);
        $this->assertNotEmpty($medicacion->FECHA_AUTORIZADO);
    }

    // --- Turnos ---

    public function test_no_permite_cargar_turno_sin_adjunto(): void
    {
        $this->auth()->post('/autorizaciones/turnos', [
            'nro_doc' => '12345678', 'practica' => 'Kinesiología',
        ])->assertSessionHasErrors('archivos');
    }

    public function test_carga_y_finaliza_turno(): void
    {
        Storage::fake('tenant');

        $this->auth()->post('/autorizaciones/turnos', [
            'nro_doc' => '12345678', 'practica' => 'Kinesiología', 'profesional' => 'Dr. Test',
            'archivos' => [UploadedFile::fake()->create('orden.pdf', 100, 'application/pdf')],
        ])->assertRedirect(route('autorizaciones.turnos'));

        $turno = Turno::where('nro_doc', '12345678')->latest('id')->firstOrFail();
        $this->assertSame('pendiente', $turno->ESTADO);
        Storage::disk('tenant')->assertExists("autorizaciones/turnos/{$turno->id}");

        $this->auth()->post("/autorizaciones/turnos/{$turno->id}/finalizar")->assertRedirect();

        $this->assertSame('FINALIZADO', $turno->fresh()->ESTADO);
    }

    // --- Patologías ---

    public function test_registra_patologia(): void
    {
        $this->auth()->post('/autorizaciones/patologias', [
            'fecha_nacimiento' => '01/01/1990', 'sexo' => 'M', 'edad' => 35,
            'localidad' => 'Posadas', 'provincia' => 'Misiones', 'patologia' => 'Diabetes',
        ])->assertRedirect(route('autorizaciones.patologias'));

        $this->assertDatabaseHas('patologias', ['patologia' => 'Diabetes', 'localidad' => 'Posadas']);
    }

    public function test_listado_patologias_accesible(): void
    {
        Patologia::create([
            'fecha_nacimiento' => '01/01/1990', 'sexo' => 'M', 'edad' => 35,
            'localidad' => 'Posadas', 'provincia' => 'Misiones', 'fecha_cronicidad' => '',
            'patologia' => 'Hipertensión', 'medicamentos' => '', 'presentacion' => '', 'fecha_receta' => '',
        ]);

        $this->auth()->get('/autorizaciones/patologias')
             ->assertStatus(200)
             ->assertSee('Hipertensión');
    }
}
