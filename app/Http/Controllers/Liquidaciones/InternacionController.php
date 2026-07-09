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
            $query->where(function ($q) use ($request) {
                $q->where('NRO_DOC', 'like', '%' . $request->q . '%')
                  ->orWhereHas('afiliado', fn($a) => $a->where('APELLIDO_NOMBRE', 'like', '%' . $request->q . '%'));
            });
        }

        $internaciones = $query->paginate(50)->withQueryString();

        return view('liquidaciones.internaciones.index', compact('internaciones'));
    }
}
