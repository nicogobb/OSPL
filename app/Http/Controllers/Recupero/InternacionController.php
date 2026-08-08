<?php

namespace App\Http\Controllers\Recupero;

use App\Http\Controllers\Concerns\HandlesDataTables;
use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\Internacion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InternacionController extends Controller
{
    use HandlesDataTables;

    // Columnas en el mismo orden que la definición `columns` del DataTable en la vista
    // (2 = Paciente y 5 = Acciones no son ordenables)
    private const DT_COLUMNS = [0 => 'ID', 1 => 'NRO_DOC', 3 => 'PRESTACION', 4 => 'OBSERVACIONES'];

    public function index()
    {
        return view('recupero.internaciones.index');
    }

    public function data(Request $request)
    {
        return $this->dataTableResponse(
            request: $request,
            baseQuery: Internacion::query()->with('afiliado'),
            columnMap: self::DT_COLUMNS,
            applyFilters: function ($q, Request $req) {
                if ($termino = trim((string) $req->input('q'))) {
                    $docs = Afiliado::where('APELLIDO_NOMBRE', 'like', "%{$termino}%")->pluck('NRO_DOC');
                    $q->where(function ($q) use ($termino, $docs) {
                        $q->where('NRO_DOC', 'like', "%{$termino}%")
                          ->orWhere('PRESTACION', 'like', "%{$termino}%")
                          ->orWhereIn('NRO_DOC', $docs);
                    });
                }
            },
            applySearch: fn ($q, $search) => $q->where(function ($q) use ($search) {
                $q->where('NRO_DOC', 'like', "%{$search}%")
                  ->orWhere('PRESTACION', 'like', "%{$search}%")
                  ->orWhere('OBSERVACIONES', 'like', "%{$search}%");
            }),
            mapRow: fn (Internacion $i) => [
                'ID'              => $i->ID,
                'NRO_DOC'         => e($i->NRO_DOC),
                'APELLIDO_NOMBRE' => e($i->afiliado->APELLIDO_NOMBRE ?? '—'),
                'PRESTACION'      => e($i->PRESTACION),
                'OBSERVACIONES'   => e(Str::limit((string) $i->OBSERVACIONES, 60)),
                'show_url'        => route('recupero.internaciones.show', $i->ID),
            ],
            defaultOrderField: 'ID',
        );
    }

    public function show($id)
    {
        $internacion = Internacion::with('afiliado')->findOrFail($id);
        $autorizaciones = $internacion->afiliado
            ? $internacion->afiliado->autorizaciones()->latest('ID_DOCUMENTO')->get()
            : collect();

        return view('recupero.internaciones.show', compact('internacion', 'autorizaciones'));
    }
}
