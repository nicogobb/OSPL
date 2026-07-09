<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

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

    public function index()
    {
        return view('admin.afiliados.sync');
    }

    public function preview(Request $request)
    {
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

        $nuevos      = [];
        $actualizados = [];
        $paraBaja    = [];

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

        return view('admin.afiliados.sync_preview', compact(
            'nuevos', 'actualizados', 'paraBaja', 'path', 'detectedHeaders'
        ));
    }

    public function apply(Request $request)
    {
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
            // Eliminar valores vacíos para no sobreescribir con nada
            $data = array_filter($excelRow, fn($v) => $v !== null && trim((string) $v) !== '');

            if (!isset($dbAfiliados[$doc])) {
                Afiliado::create(array_merge($data, ['ESTADO' => 'ACTIVO']));
                $creados++;
            } else {
                $afiliado = $dbAfiliados[$doc];
                $afiliado->update(array_merge($data, ['ESTADO' => 'ACTIVO']));
                $actualizados++;
            }
        }

        // Dar de baja solo los marcados por el admin
        foreach ($request->input('bajas', []) as $doc) {
            Afiliado::where('NRO_DOC', $doc)->update(['ESTADO' => 'BAJA']);
            $bajas++;
        }

        Storage::disk('local')->delete($path);

        $msg = "Sincronización completada — {$creados} nuevos, {$actualizados} actualizados, {$bajas} dados de baja.";
        return redirect()->route('admin.afiliados')->with('success', $msg);
    }

    // ---------- helpers ----------

    private function parseExcel(string $fullPath): array
    {
        $spreadsheet = IOFactory::load($fullPath);
        $worksheet   = $spreadsheet->getActiveSheet();
        $rawRows     = $worksheet->toArray(null, true, true, false);

        if (empty($rawRows)) {
            return [[], []];
        }

        $rawHeaders = $rawRows[0];

        // Mapear índice de columna → campo de BD
        $colMap = [];
        foreach ($rawHeaders as $idx => $rawHeader) {
            $normalized = $this->normalizeHeader((string) $rawHeader);
            foreach (self::$COLUMN_MAP as $dbField => $aliases) {
                foreach ($aliases as $alias) {
                    if ($normalized === $this->normalizeHeader($alias)) {
                        $colMap[$idx] = $dbField;
                        break 2;
                    }
                }
            }
        }

        // Headers detectados: dbField → nombre original en el Excel
        $detectedHeaders = [];
        foreach ($rawHeaders as $idx => $rawHeader) {
            if (isset($colMap[$idx])) {
                $detectedHeaders[$colMap[$idx]] = $rawHeader;
            }
        }

        // Filas de datos
        $rows = [];
        for ($i = 1; $i < count($rawRows); $i++) {
            $rawRow = $rawRows[$i];
            $row    = [];
            foreach ($colMap as $idx => $dbField) {
                $row[$dbField] = isset($rawRow[$idx]) ? trim((string) $rawRow[$idx]) : null;
            }
            // Ignorar filas completamente vacías
            if (array_filter($row, fn($v) => $v !== null && $v !== '')) {
                $rows[] = $row;
            }
        }

        return [$detectedHeaders, $rows];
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
            if (isset($excelRow[$field]) && $excelRow[$field] !== null) {
                if (trim((string) $excelRow[$field]) !== trim((string) ($afiliado->$field ?? ''))) {
                    return true;
                }
            }
        }
        return false;
    }
}
