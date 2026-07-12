<?php

namespace App\Http\Controllers\SaludMental;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;

class HomeController extends Controller
{
    public function index()
    {
        $pendientes = Autorizacion::whereIn('ESTADO', ['pendiente', 'PENDIENTE'])
            ->where('DESTINO', 'SALUD_MENTAL')
            ->count();

        return view('saludmental.home', compact('pendientes'));
    }
}
