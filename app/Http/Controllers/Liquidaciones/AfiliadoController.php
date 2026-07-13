<?php

namespace App\Http\Controllers\Liquidaciones;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\Autorizacion;
use App\Models\HistoriaClinica;
use Illuminate\Http\Request;

class AfiliadoController extends Controller
{
    public function index(Request $request)
    {
        $afiliados = collect();

        if ($request->filled('q') && strlen($request->q) >= 2) {
            $afiliados = Afiliado::buscar($request->q)->paginate(30)->withQueryString();
        }

        return view('liquidaciones.afiliados.index', compact('afiliados'));
    }

    public function show($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $autorizaciones = Autorizacion::where('NRO_DOC', $nro_doc)->latest('ID_DOCUMENTO')->get();

        return view('liquidaciones.afiliados.show', compact('afiliado', 'autorizaciones'));
    }

    public function hc($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $historias = HistoriaClinica::where('NRO_DOC', $nro_doc)->orderByDesc('ID')->get();

        return view('liquidaciones.afiliados.hc', compact('afiliado', 'historias'));
    }
}
