<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;

class HomeController extends Controller
{
    public function index()
    {
        $pendientes = Autorizacion::pendientes()->latest('ID_DOCUMENTO')->take(10)->get();
        return view('autorizaciones.home', compact('pendientes'));
    }
}
