<?php

namespace App\Http\Controllers\SaludMental;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;

class AfiliadoController extends Controller
{
    public function index()
    {
        return view('saludmental.afiliados.index');
    }

    public function show($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        return view('saludmental.afiliados.show', compact('afiliado'));
    }
}
