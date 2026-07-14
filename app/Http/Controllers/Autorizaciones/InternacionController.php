<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\Internacion;
use App\Services\ArchivoService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InternacionController extends Controller
{
    public function __construct(private ArchivoService $archivos, private RecordService $records) {}

    public function create()
    {
        return view('autorizaciones.internaciones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NRO_DOC'       => 'required|string',
            'PRESTACION'    => 'required|string|max:255',
            'OBSERVACIONES' => 'nullable|string|max:255',
            'archivos'      => 'required|array|min:1',
            'archivos.*'    => 'file|max:20480',
        ], [
            'archivos.required' => 'Adjuntá al menos un archivo para cargar la internación.',
        ]);

        $afiliado = Afiliado::where('NRO_DOC', $request->NRO_DOC)->first();
        if ($afiliado && $afiliado->isBaja()) {
            return back()->withInput()
                ->with('error', "El afiliado {$afiliado->APELLIDO_NOMBRE} está dado de baja. No se pueden cargar internaciones.");
        }

        $internacion = Internacion::create([
            'NRO_DOC'       => $request->NRO_DOC,
            'PRESTACION'    => $request->PRESTACION,
            'OBSERVACIONES' => $request->OBSERVACIONES ?? '',
        ]);

        $this->archivos->guardar($request->file('archivos'), $internacion->ID, 'internacion');
        $this->records->log('INTERNACIONES', $internacion->ID, $internacion->NRO_DOC, 'FINALIZADO');

        return redirect()->route('autorizaciones.home')->with('success', 'Internación cargada correctamente.');
    }
}
