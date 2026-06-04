<?php

namespace App\Http\Controllers\Comun;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;

class AfiliadoController extends Controller
{
    public function show()
    {
        $afiliado = Afiliado::where('NRO_DOC', auth()->user()->username)->first();
        return view('comun.afiliados.show', compact('afiliado'));
    }
}
