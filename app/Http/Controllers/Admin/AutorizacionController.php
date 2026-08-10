<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesDataTables;
use App\Http\Controllers\Controller;
use App\Models\Autorizacion;
use App\Services\AutorizacionInvalidationService;
use Illuminate\Http\Request;

class AutorizacionController extends Controller
{
    use HandlesDataTables;

    public function __construct(private AutorizacionInvalidationService $invalidacion) {}

    // Columnas en el mismo orden que la definición `columns` del DataTable en la vista
    private const DT_COLUMNS = ['ID_DOCUMENTO', 'NRO_DOC', 'TITULO', 'TIPO_GESTION', 'PRESTADOR', 'FECHA_CARGA', 'ESTADO'];

    public function index()
    {
        return view('admin.autorizaciones.index');
    }

    // Endpoint AJAX server-side para el DataTable (la tabla tiene decenas de miles de filas,
    // cargarlas todas de una en el HTML es demasiado lento).
    public function data(Request $request)
    {
        return $this->dataTableResponse(
            request: $request,
            baseQuery: Autorizacion::query(),
            columnMap: self::DT_COLUMNS,
            applyFilters: null,
            applySearch: fn ($q, $search) => $q->where(function ($q) use ($search) {
                $q->where('NRO_DOC', 'like', "%{$search}%")
                  ->orWhere('TITULO', 'like', "%{$search}%")
                  ->orWhere('PRESTADOR', 'like', "%{$search}%")
                  ->orWhere('TIPO_GESTION', 'like', "%{$search}%")
                  ->orWhere('ESTADO', 'like', "%{$search}%");
            }),
            mapRow: fn (Autorizacion $a) => [
                'ID_DOCUMENTO' => $a->ID_DOCUMENTO,
                'NRO_DOC'      => e($a->NRO_DOC),
                'TITULO'       => e($a->TITULO),
                'TIPO_GESTION' => e($a->TIPO_GESTION),
                'PRESTADOR'    => e($a->PRESTADOR),
                'FECHA_CARGA'  => e($a->FECHA_CARGA),
                'ESTADO'       => e(strtoupper($a->ESTADO)),
                'estado_badge' => in_array($a->ESTADO, ['FINALIZADO', 'AUTORIZADO']) ? 'success' : ($a->ESTADO === 'PENDIENTE' ? 'warning text-dark' : 'secondary'),
                'show_url'     => route('admin.autorizaciones.show', $a->ID_DOCUMENTO),
            ],
            defaultOrderField: 'ID_DOCUMENTO',
        );
    }

    public function show($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        return view('admin.autorizaciones.show', compact('autorizacion'));
    }

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        if (!$this->invalidacion->invalidar($autorizacion, $request->motivo)) {
            return back()->with('error', 'Esta autorización ya fue invalidada/rechazada previamente.');
        }

        return back()->with('success', 'Autorización invalidada.');
    }
}
