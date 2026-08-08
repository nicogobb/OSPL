<?php

namespace Tests\Feature\Admin;

use App\Models\Afiliado;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class AfiliadoSyncTest extends TestCase
{
    use DatabaseTransactions;

    private function auth(): static
    {
        return $this->loginAs('admin');
    }

    // Genera un .xlsx real (no un fake de contenido random — el controller lo parsea de
    // verdad con PhpSpreadsheet) con las filas indicadas. $filas[0] son los headers.
    private function excelDePrueba(array $filas): UploadedFile
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($filas, null, 'A1');

        $path = tempnam(sys_get_temp_dir(), 'afiliados_test_') . '.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        return new UploadedFile($path, 'padron.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    public function test_preview_detecta_nuevos_actualizados_y_candidatos_a_baja(): void
    {
        $existente = Afiliado::create([
            'NRO_DOC' => '11111111', 'APELLIDO_NOMBRE' => 'Viejo Nombre', 'SEXO' => 'M',
            'PRESTACION' => 'PLAN A', 'ESTADO' => 'ACTIVO', 'EMAIL' => '', 'ESTADO_CIVIL' => '',
            'NACIONALIDAD' => '', 'PROVINCIA' => '', 'FECHA_ALTA' => '',
        ]);

        $sinCambios = Afiliado::create([
            'NRO_DOC' => '22222222', 'APELLIDO_NOMBRE' => 'Sin Cambios', 'SEXO' => 'F',
            'PRESTACION' => 'PLAN B', 'ESTADO' => 'ACTIVO', 'EMAIL' => '', 'ESTADO_CIVIL' => '',
            'NACIONALIDAD' => '', 'PROVINCIA' => '', 'FECHA_ALTA' => '',
        ]);

        // No aparece en el Excel -> candidato a baja
        $paraBaja = Afiliado::create([
            'NRO_DOC' => '33333333', 'APELLIDO_NOMBRE' => 'Va A Baja', 'SEXO' => 'M',
            'PRESTACION' => 'PLAN C', 'ESTADO' => 'ACTIVO', 'EMAIL' => '', 'ESTADO_CIVIL' => '',
            'NACIONALIDAD' => '', 'PROVINCIA' => '', 'FECHA_ALTA' => '',
        ]);

        $excel = $this->excelDePrueba([
            ['DNI', 'APELLIDO_NOMBRE', 'PRESTACION'],
            ['11111111', 'Nombre Actualizado', 'PLAN A'],
            ['22222222', 'Sin Cambios', 'PLAN B'],
            ['44444444', 'Afiliado Nuevo', 'PLAN D'],
        ]);

        $resp = $this->auth()->post('/admin/afiliados/sync/preview', ['archivo' => $excel]);

        $resp->assertStatus(200);
        $resp->assertViewHas('nuevos', fn ($nuevos) => count($nuevos) === 1);
        $resp->assertViewHas('actualizados', fn ($act) => count($act) === 1);
        $resp->assertViewHas('paraBaja', fn ($baja) => count($baja) === 1 && $baja[0]->NRO_DOC === '33333333');
    }

    public function test_apply_crea_actualiza_y_da_de_baja_segun_lo_confirmado(): void
    {
        Afiliado::create([
            'NRO_DOC' => '11111111', 'APELLIDO_NOMBRE' => 'Viejo Nombre', 'SEXO' => 'M',
            'PRESTACION' => 'PLAN A', 'ESTADO' => 'ACTIVO', 'EMAIL' => '', 'ESTADO_CIVIL' => '',
            'NACIONALIDAD' => '', 'PROVINCIA' => '', 'FECHA_ALTA' => '',
        ]);

        $paraBaja = Afiliado::create([
            'NRO_DOC' => '33333333', 'APELLIDO_NOMBRE' => 'Va A Baja', 'SEXO' => 'M',
            'PRESTACION' => 'PLAN C', 'ESTADO' => 'ACTIVO', 'EMAIL' => '', 'ESTADO_CIVIL' => '',
            'NACIONALIDAD' => '', 'PROVINCIA' => '', 'FECHA_ALTA' => '',
        ]);

        $noConfirmadoParaBaja = Afiliado::create([
            'NRO_DOC' => '55555555', 'APELLIDO_NOMBRE' => 'Sigue Activo Sin Confirmar', 'SEXO' => 'F',
            'PRESTACION' => 'PLAN E', 'ESTADO' => 'ACTIVO', 'EMAIL' => '', 'ESTADO_CIVIL' => '',
            'NACIONALIDAD' => '', 'PROVINCIA' => '', 'FECHA_ALTA' => '',
        ]);

        $excel = $this->excelDePrueba([
            ['DNI', 'APELLIDO_NOMBRE', 'PRESTACION'],
            ['11111111', 'Nombre Actualizado', 'PLAN A'],
            ['44444444', 'Afiliado Nuevo', 'PLAN D'],
        ]);

        // preview() sube el archivo y lo deja en storage/sync/{uuid}.xlsx, devuelve el path en la vista
        $previewResp = $this->auth()->post('/admin/afiliados/sync/preview', ['archivo' => $excel]);
        $path = $previewResp->viewData('path');
        $this->assertNotNull($path, 'El preview no devolvio el path del archivo temporal.');

        $this->auth()->post('/admin/afiliados/sync/apply', [
            'path'    => $path,
            'periodo' => '203001',
            'bajas'   => ['33333333'],
        ])->assertRedirect();

        $this->assertDatabaseHas('afiliados', [
            'NRO_DOC' => '11111111', 'APELLIDO_NOMBRE' => 'Nombre Actualizado', 'ESTADO' => 'ACTIVO',
        ]);
        $this->assertDatabaseHas('afiliados', [
            'NRO_DOC' => '44444444', 'APELLIDO_NOMBRE' => 'Afiliado Nuevo', 'ESTADO' => 'ACTIVO',
        ]);
        $this->assertSame('BAJA', $paraBaja->fresh()->ESTADO);
        // No estaba en el Excel pero tampoco se marco el checkbox de baja -> sigue activo
        $this->assertSame('ACTIVO', $noConfirmadoParaBaja->fresh()->ESTADO);

        // El mismo Excel tambien queda como snapshot de padron_historico para el periodo indicado
        $enPadron = DB::table('padron_historico')->where('PERIODO', '203001')->count();
        $this->assertSame(2, $enPadron, 'Se esperaban 2 filas en padron_historico para el periodo de prueba.');
    }

    public function test_preview_sin_columna_dni_muestra_error(): void
    {
        $excel = $this->excelDePrueba([
            ['NOMBRE', 'TELEFONO'],
            ['Alguien', '123456'],
        ]);

        $this->auth()->post('/admin/afiliados/sync/preview', ['archivo' => $excel])
             ->assertRedirect()
             ->assertSessionHas('error');
    }
}
