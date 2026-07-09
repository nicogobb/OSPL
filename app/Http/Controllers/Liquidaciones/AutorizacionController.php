<?php

namespace App\Http\Controllers\Liquidaciones;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;
use Illuminate\Http\Request;

class AutorizacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Autorizacion::where('ESTADO', 'autorizada')->latest('ID_DOCUMENTO');

        if ($request->filled('prestador')) {
            $query->where('PRESTADOR', 'like', '%' . $request->prestador . '%');
        }
        if ($request->filled('desde')) {
            $query->where('FECHA_AUTORIZADO', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $query->where('FECHA_AUTORIZADO', '<=', $request->hasta);
        }

        $autorizaciones = $query->paginate(50)->withQueryString();

        return view('liquidaciones.autorizaciones.index', compact('autorizaciones'));
    }

    public function show($id)
    {
        $autorizacion = Autorizacion::with('afiliado')->findOrFail($id);
        return view('liquidaciones.autorizaciones.show', compact('autorizacion'));
    }
}
