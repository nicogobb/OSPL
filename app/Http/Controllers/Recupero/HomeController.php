<?php

namespace App\Http\Controllers\Recupero;

use App\Http\Controllers\Controller;
use App\Models\Internacion;
use App\Models\Autorizacion;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'internaciones'   => Internacion::count(),
            'autorizaciones'  => Autorizacion::count(),
            'autorizadas'     => Autorizacion::where('ESTADO', 'AUTORIZADO')->count(),
            'finalizadas'     => Autorizacion::where('ESTADO', 'FINALIZADO')->count(),
        ];
        return view('recupero.home', compact('stats'));
    }
}
