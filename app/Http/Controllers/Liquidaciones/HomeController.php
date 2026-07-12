<?php

namespace App\Http\Controllers\Liquidaciones;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;
use App\Models\Traslado;
use App\Models\Internacion;
use App\Models\Medicacion;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'autorizaciones_autorizadas' => Autorizacion::whereIn('ESTADO', ['FINALIZADO', 'AUTORIZADO'])->count(),
            'traslados_autorizados'      => Traslado::where('ESTADO', 'AUTORIZADO')->count(),
            'internaciones'              => Internacion::count(),
            'medicaciones_autorizadas'   => Medicacion::where('ESTADO', 'AUTORIZADO')->count(),
        ];
        return view('liquidaciones.home', compact('stats'));
    }
}
