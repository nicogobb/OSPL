<?php

namespace App\Http\Controllers\SaludMental;

use App\Http\Controllers\Controller;
use App\Models\SaludEvolucion;
use Illuminate\Http\Request;

class EvolucionController extends Controller
{
    public function index($nro_doc)
    {
        $evoluciones = SaludEvolucion::where('NRO_DOC', $nro_doc)->latest('id_documento')->get();
        return view('saludmental.evolucion.index', compact('evoluciones', 'nro_doc'));
    }

    public function store(Request $request)
    {
        SaludEvolucion::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'NRO_DOC' => $request->NRO_DOC,
            'USER_ID' => auth()->id(),
            'FECHA_CARGA' => now()->format('d/m/Y H:i'),
        ]);
        return back()->with('success', 'Evolución cargada.');
    }
}
