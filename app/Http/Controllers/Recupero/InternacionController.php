<?php

namespace App\Http\Controllers\Recupero;

use App\Http\Controllers\Controller;
use App\Models\Internacion;
use Illuminate\Http\Request;

class InternacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Internacion::with('afiliado')->orderBy('ID', 'desc');

        if ($request->filled('q')) {
            $termino = $request->q;
            $docs = \App\Models\Afiliado::where('APELLIDO_NOMBRE', 'like', "%{$termino}%")
                ->pluck('NRO_DOC');
            $query->where(function ($q) use ($termino, $docs) {
                $q->where('NRO_DOC', 'like', "%{$termino}%")
                  ->orWhere('PRESTACION', 'like', "%{$termino}%")
                  ->orWhereIn('NRO_DOC', $docs);
            });
        }

        $internaciones = $query->paginate(50)->withQueryString();

        return view('recupero.internaciones.index', compact('internaciones'));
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
