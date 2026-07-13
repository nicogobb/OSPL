<?php

namespace App\Http\Controllers\Recupero;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\HistoriaClinica;
use App\Models\Internacion;
use Illuminate\Http\Request;

class AfiliadoController extends Controller
{
    public function index(Request $request)
    {
        $afiliados = collect();

        if ($request->filled('q') && strlen($request->q) >= 2) {
            $afiliados = Afiliado::buscar($request->q)->paginate(30)->withQueryString();
        }

        return view('recupero.afiliados.index', compact('afiliados'));
    }

    public function show($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $internaciones = Internacion::where('NRO_DOC', $nro_doc)->orderBy('ID', 'desc')->get();
        $autorizaciones = $afiliado->autorizaciones()->latest('ID_DOCUMENTO')->get();

        return view('recupero.afiliados.show', compact('afiliado', 'internaciones', 'autorizaciones'));
    }

    public function hc($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $historias = HistoriaClinica::where('NRO_DOC', $nro_doc)->orderByDesc('ID')->get();

        return view('recupero.afiliados.hc', compact('afiliado', 'historias'));
    }
}
