<?php

namespace App\Http\Controllers\Liquidaciones;

use App\Http\Controllers\Controller;
use App\Models\Medicacion;
use Illuminate\Http\Request;

class MedicacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicacion::with('afiliado')->orderBy('ID', 'desc');

        if ($request->filled('estado')) {
            $query->where('ESTADO', $request->estado);
        }
        if ($request->filled('q')) {
            $query->where('NRO_DOC', 'like', '%' . $request->q . '%');
        }

        $medicaciones = $query->paginate(50)->withQueryString();

        return view('liquidaciones.medicacion.index', compact('medicaciones'));
    }
}
