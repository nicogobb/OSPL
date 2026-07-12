<?php

namespace App\Http\Controllers\SaludMental;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\HistoriaClinica;

class HcController extends Controller
{
    public function index($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $historias = HistoriaClinica::where('NRO_DOC', $nro_doc)
            ->orderByDesc('ID')
            ->get();

        return view('saludmental.hc.index', compact('afiliado', 'historias'));
    }
}
