<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\Autorizacion;

class AfiliadoController extends Controller
{
    public function index()
    {
        return view('autorizaciones.afiliados.index');
    }

    public function show($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $autorizaciones = Autorizacion::where('NRO_DOC', $nro_doc)->latest('ID_DOCUMENTO')->get();
        return view('autorizaciones.afiliados.show', compact('afiliado', 'autorizaciones'));
    }
}
