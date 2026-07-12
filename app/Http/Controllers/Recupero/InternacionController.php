<?php

namespace App\Http\Controllers\Recupero;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\Internacion;
use Illuminate\Http\Request;

class InternacionController extends Controller
{
    // Columnas en el mismo orden que la definición `columns` del DataTable en la vista
    // (2 = Paciente y 5 = Acciones no son ordenables)
    private const DT_COLUMNS = [0 => 'ID', 1 => 'NRO_DOC', 3 => 'PRESTACION', 4 => 'OBSERVACIONES'];

    public function index()
    {
        return view('recupero.internaciones.index');
    }

    public function data(Request $request)
    {
        $query = Internacion::query();

        if ($termino = trim((string) $request->input('q'))) {
            $docs = Afiliado::where('APELLIDO_NOMBRE', 'like', "%{$termino}%")->pluck('NRO_DOC');
            $query->where(function ($q) use ($termino, $docs) {
                $q->where('NRO_DOC', 'like', "%{$termino}%")
                  ->orWhere('PRESTACION', 'like', "%{$termino}%")
                  ->orWhereIn('NRO_DOC', $docs);
            });
        }

        $recordsTotal = Internacion::count();

        if ($search = trim((string) $request->input('search.value'))) {
            $query->where(function ($q) use ($search) {
                $q->where('NRO_DOC', 'like', "%{$search}%")
                  ->orWhere('PRESTACION', 'like', "%{$search}%")
                  ->orWhere('OBSERVACIONES', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count();

        $orderCol   = (int) $request->input('order.0.column', 0);
        $orderField = self::DT_COLUMNS[$orderCol] ?? 'ID';
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $rows = $query->with('afiliado')
            ->orderBy($orderField, $orderDir)
            ->skip((int) $request->input('start', 0))
            ->take(min((int) $request->input('length', 50), 100))
            ->get();

        $data = $rows->map(fn (Internacion $i) => [
            'ID'              => $i->ID,
            'NRO_DOC'         => e($i->NRO_DOC),
            'APELLIDO_NOMBRE' => e($i->afiliado->APELLIDO_NOMBRE ?? '—'),
            'PRESTACION'      => e($i->PRESTACION),
            'OBSERVACIONES'   => e(\Illuminate\Support\Str::limit((string) $i->OBSERVACIONES, 60)),
            'show_url'        => route('recupero.internaciones.show', $i->ID),
        ]);

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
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
