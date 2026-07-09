<?php

namespace App\Http\Controllers\Liquidaciones;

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
                  ->orWhereIn('NRO_DOC', $docs);
            });
        }

        $internaciones = $query->paginate(50)->withQueryString();

        return view('liquidaciones.internaciones.index', compact('internaciones'));
    }
}
