<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class AfiliadoSyncController extends Controller
{
    // Aliases aceptados por columna de BD
    private static array $COLUMN_MAP = [
        'NRO_DOC'          => ['NRO_DOC', 'DNI', 'DOCUMENTO', 'NRO DOC', 'NUMERO DOCUMENTO', 'N DOC'],
        'APELLIDO_NOMBRE'  => ['APELLIDO_NOMBRE', 'NOMBRE', 'APELLIDO Y NOMBRE', 'APELLIDO/NOMBRE', 'APELLIDO NOMBRE'],
        'CUIL'             => ['CUIL'],
        'CUIL_TITULAR'     => ['CUIL_TITULAR', 'CUIL TITULAR', 'CUIL TIT'],
        'PARENTESCO'       => ['PARENTESCO'],
        'SEXO'             => ['SEXO'],
        'FECHA_NACIMIENTO' => ['FECHA_NACIMIENTO', 'FECHA NAC', 'FECHA DE NACIMIENTO', 'F NACIMIENTO', 'F NAC'],
        'DOMICILIO'        => ['DOMICILIO'],
        'DEPARTAMENTO'     => ['DEPARTAMENTO', 'DEPTO', 'DPTO'],
        'PROVINCIA'        => ['PROVINCIA'],
        'TELEFONO'         => ['TELEFONO', 'TEL', 'TELEFONO FIJO'],
        'CELULAR'          => ['CELULAR', 'CEL', 'MOVIL'],
        'CELULAR2'         => ['CELULAR2', 'CEL 2', 'CELULAR 2', 'CEL2'],
        'EMAIL'            => ['EMAIL', 'CORREO', 'E-MAIL', 'MAIL', 'CORREO ELECTRONICO'],
        'PRESTACION'       => ['PRESTACION', 'PLAN', 'COBERTURA'],
        'FECHA_ALTA'       => ['FECHA_ALTA', 'FECHA ALTA', 'F ALTA'],
        'ESTADO_CIVIL'     => ['ESTADO_CIVIL', 'ESTADO CIVIL'],
        'NACIONALIDAD'     => ['NACIONALIDAD'],
    ];

    // Campos NOT NULL sin default en la BD → deben tener al menos ''
    private static array $FIELD_DEFAULTS = [
        'EMAIL'        => '',
        'ESTADO_CIVIL' => '',
        'NACIONALIDAD' => '',
        'PROVINCIA'    => '',
        'FECHA_ALTA'   => '',
        'PRESTACION'   => '',
    ];

    // Columnas que contienen fechas (se convierten desde serial Excel si son numéricas)
    private static array $DATE_FIELDS = [
        'FECHA_NACIMIENTO', 'FECHA_ALTA', 'FECHA_EDICION', 'TS_BEGIN',
    ];

    public function index()
    {
        return view('admin.afiliados.sync');
    }

    public function preview(Request $request)
    {
        ini_set('memory_limit', '512M');
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls|max:25600',
        ], [
            'archivo.required'  => 'Seleccioná un archivo Excel.',
            'archivo.file'      => 'El archivo no se pudo subir. Verificá que el archivo sea válido.',
            'archivo.uploaded'  => 'El archivo es demasiado grande o falló la subida. Máximo permitido: 25 MB.',
            'archivo.mimes'     => 'El archivo debe ser .xlsx o .xls.',
            'archivo.max'       => 'El archivo no puede superar 25 MB.',
        ]);

        $uuid = (string) Str::uuid();
        $path = $request->file('archivo')->storeAs('sync', "{$uuid}.xlsx", 'local');

        [$detectedHeaders, $rows] = $this->parseExcel(Storage::disk('local')->path($path));

        if (!isset($detectedHeaders['NRO_DOC'])) {
            Storage::disk('local')->delete($path);
            $cols = implode(', ', array_values($detectedHeaders)) ?: '(ninguna)';
            return back()->with('error', "No se encontró la columna de DNI. Columnas detectadas: {$cols}");
        }

        // Indexar filas del Excel por NRO_DOC
        $excelByDoc = [];
        foreach ($rows as $row) {
            $doc = trim((string) ($row['NRO_DOC'] ?? ''));
            if ($doc !== '') {
                $excelByDoc[$doc] = $row;
            }
        }

        // Cargar todos los afiliados de la BD
        $dbAfiliados = Afiliado::orderBy('APELLIDO_NOMBRE')->get()->keyBy('NRO_DOC');

        $nuevos       = [];
        $actualizados = [];
        $paraBaja     = [];

        foreach ($excelByDoc as $doc => $excelRow) {
            if (!isset($dbAfiliados[$doc])) {
                $nuevos[] = $excelRow;
            } else {
                if ($this->hasMeaningfulChanges($dbAfiliados[$doc], $excelRow)) {
                    $actualizados[] = [
                        'db'    => $dbAfiliados[$doc],
                        'excel' => $excelRow,
                    ];
                }
            }
        }

        // Activos en BD que no aparecen en el Excel → candidatos a BAJA
        foreach ($dbAfiliados as $doc => $afiliado) {
            if ($afiliado->isActivo() && !isset($excelByDoc[$doc])) {
                $paraBaja[] = $afiliado;
            }
        }

        $periodoDefault = now()->format('Ym');

        return view('admin.afiliados.sync_preview', compact(
            'nuevos', 'actualizados', 'paraBaja', 'path', 'detectedHeaders', 'periodoDefault'
        ));
    }

    public function apply(Request $request)
    {
        ini_set('memory_limit', '512M');
        $path     = $request->input('path');
        $fullPath = Storage::disk('local')->path($path);

        if (!file_exists($fullPath)) {
            return redirect()->route('admin.afiliados.sync')
                ->with('error', 'El archivo temporal expiró. Volvé a subir el Excel.');
        }

        [$detectedHeaders, $rows] = $this->parseExcel($fullPath);

        $excelByDoc = [];
        foreach ($rows as $row) {
            $doc = trim((string) ($row['NRO_DOC'] ?? ''));
            if ($doc !== '') {
                $excelByDoc[$doc] = $row;
            }
        }

        $dbAfiliados = Afiliado::all()->keyBy('NRO_DOC');

        $creados      = 0;
        $actualizados = 0;
        $bajas        = 0;

        foreach ($excelByDoc as $doc => $excelRow) {
            // Solo mantener valores no vacíos del Excel para no pisar con nada
            $data = array_filter($excelRow, fn($v) => $v !== null && trim((string) $v) !== '');

            if (!isset($dbAfiliados[$doc])) {
                // Para nuevos: fusionar defaults (campos NOT NULL) con los datos del Excel
                Afiliado::create(array_merge(self::$FIELD_DEFAULTS, $data, ['ESTADO' => 'ACTIVO']));
                $creados++;
            } else {
                $afiliado = $dbAfiliados[$doc];
                // Solo tocar la BD si hay una diferencia real (mismo criterio que preview()) o si hay que reactivarlo
                $necesitaUpdate = $this->hasMeaningfulChanges($afiliado, $excelRow) || $afiliado->ESTADO !== 'ACTIVO';
                if ($necesitaUpdate) {
                    $afiliado->update(array_merge($data, ['ESTADO' => 'ACTIVO']));
                    $actualizados++;
                }
            }
        }

        // Dar de baja solo los marcados por el admin
        foreach ($request->input('bajas', []) as $doc) {
            Afiliado::where('NRO_DOC', $doc)->update(['ESTADO' => 'BAJA']);
            $bajas++;
        }

        $periodoFilas = $this->actualizarPadronHistorico($request->input('periodo'), $excelByDoc);

        Storage::disk('local')->delete($path);

        $msg = "Sincronización completada — {$creados} nuevos, {$actualizados} actualizados, {$bajas} dados de baja. "
             . "Padrón histórico actualizado: {$periodoFilas} filas.";
        return redirect()->route('admin.afiliados')->with('success', $msg);
    }

    // Vuelca el mismo Excel de afiliados como snapshot del padron_historico para el periodo
    // indicado (por defecto, el mes actual). Reemplaza la dependencia del dump mensual de
    // Hostinger: cada sync de afiliados es a la vez el padron del mes.
    private function actualizarPadronHistorico(?string $periodo, array $excelByDoc): int
    {
        $periodo = preg_match('/^\d{6}$/', (string) $periodo) ? $periodo : now()->format('Ym');

        $filas = [];
        foreach ($excelByDoc as $doc => $excelRow) {
            $filas[] = [
                'PERIODO'   => $periodo,
                'NRO_DOC'   => $doc,
                'NOMBRE'    => trim((string) ($excelRow['APELLIDO_NOMBRE'] ?? '')),
                'PRESTADOR' => trim((string) ($excelRow['PRESTACION'] ?? '')),
            ];
        }

        foreach (array_chunk($filas, 500) as $lote) {
            DB::table('padron_historico')->upsert($lote, ['PERIODO', 'NRO_DOC'], ['NOMBRE', 'PRESTADOR']);
        }

        return count($filas);
    }

    // ---------- helpers ----------

    private function parseExcel(string $fullPath): array
    {
        $reader = IOFactory::createReaderForFile($fullPath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($fullPath);
        $worksheet   = $spreadsheet->getActiveSheet();

        $colMap          = [];
        $detectedHeaders = [];
        $rows            = [];
        $firstRow        = true;

        foreach ($worksheet->getRowIterator() as $row) {
            $cellValues = [];
            foreach ($row->getCellIterator() as $cell) {
                $cellValues[] = $cell->getCalculatedValue();
            }

            if ($firstRow) {
                foreach ($cellValues as $idx => $rawHeader) {
                    $normalized = $this->normalizeHeader((string) $rawHeader);
                    foreach (self::$COLUMN_MAP as $dbField => $aliases) {
                        foreach ($aliases as $alias) {
                            if ($normalized === $this->normalizeHeader($alias)) {
                                $colMap[$idx]              = $dbField;
                                $detectedHeaders[$dbField] = $rawHeader;
                                break 2;
                            }
                        }
                    }
                }
                $firstRow = false;
                continue;
            }

            $mappedRow = [];
            foreach ($colMap as $idx => $dbField) {
                $raw = $cellValues[$idx] ?? null;
                $val = $this->processValue($dbField, $raw);
                $mappedRow[$dbField] = $val;
            }

            if (array_filter($mappedRow, fn($v) => $v !== null && $v !== '')) {
                $rows[] = $mappedRow;
            }
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return [$detectedHeaders, $rows];
    }

    private function processValue(string $dbField, mixed $raw): ?string
    {
        if ($raw === null || $raw === '') {
            return null;
        }

        // Si el campo es de fecha y el valor es un número, es un serial de Excel
        if (in_array($dbField, self::$DATE_FIELDS, true) && is_numeric($raw)) {
            try {
                $dt = ExcelDate::excelToDateTimeObject((float) $raw);
                return $dt->format('d/m/Y');
            } catch (\Throwable) {
                // Si falla la conversión, devolver el valor original como string
            }
        }

        // Para NRO_DOC y CUIL: asegurar que no tengan decimales (Excel los puede leer como float)
        if (in_array($dbField, ['NRO_DOC', 'CUIL', 'CUIL_TITULAR'], true) && is_numeric($raw)) {
            return (string) (int) $raw;
        }

        return trim((string) $raw);
    }

    private function normalizeHeader(string $header): string
    {
        $header = mb_strtoupper(trim($header));
        $header = str_replace(
            ['Á','É','Í','Ó','Ú','Ü','Ñ','á','é','í','ó','ú','ü','ñ'],
            ['A','E','I','O','U','U','N','A','E','I','O','U','U','N'],
            $header
        );
        $header = preg_replace('/[\.\-_]+/', ' ', $header);
        $header = preg_replace('/\s+/', ' ', $header);
        return trim($header);
    }

    private function hasMeaningfulChanges(Afiliado $afiliado, array $excelRow): bool
    {
        $fields = ['APELLIDO_NOMBRE', 'DOMICILIO', 'PRESTACION', 'CUIL', 'TELEFONO', 'CELULAR', 'EMAIL', 'PROVINCIA'];
        foreach ($fields as $field) {
            if (isset($excelRow[$field]) && $excelRow[$field] !== null && $excelRow[$field] !== '') {
                if (trim((string) $excelRow[$field]) !== trim((string) ($afiliado->$field ?? ''))) {
                    return true;
                }
            }
        }
        return false;
    }
}
