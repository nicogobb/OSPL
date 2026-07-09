<?php

namespace App\Http\Controllers\Liquidaciones;

use App\Http\Controllers\Controller;
use App\Models\Traslado;
use Illuminate\Http\Request;

class TrasladoController extends Controller
{
    public function index(Request $request)
    {
        $query = Traslado::orderBy('ID', 'desc');

        if ($request->filled('estado')) {
            $query->where('ESTADO', $request->estado);
        }
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('APEYNOM', 'like', '%' . $request->q . '%')
                  ->orWhere('NRO_DOC', 'like', '%' . $request->q . '%');
            });
        }

        $traslados = $query->paginate(50)->withQueryString();

        return view('liquidaciones.traslados.index', compact('traslados'));
    }
}
