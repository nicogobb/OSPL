<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\AutUrgente;

class HomeController extends Controller
{
    public function index()
    {
        $urgentes = AutUrgente::where('ESTADO', 'pendiente')->latest('ID_DOCUMENTO')->take(10)->get();
        return view('auditoria.home', compact('urgentes'));
    }
}
