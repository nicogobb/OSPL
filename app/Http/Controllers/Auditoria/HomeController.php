<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;
use App\Models\AutUrgente;

class HomeController extends Controller
{
    public function index()
    {
        // 'pendiente' (minúscula) es un valor legacy que ninguna urgente llega a tener en la
        // práctica (se autoaprueban al cargar) — se deja el filtro tal cual para no romper nada,
        // pero la cola real de trabajo de Auditoría hoy es $pendientes (autorizaciones comunes).
        $urgentes   = AutUrgente::where('ESTADO', 'pendiente')->latest('ID_DOCUMENTO')->take(10)->get();
        $pendientes = Autorizacion::pendientes()->where('DESTINO', '!=', 'SALUD_MENTAL')->oldest('ID_DOCUMENTO')->take(10)->get();

        return view('auditoria.home', compact('urgentes', 'pendientes'));
    }
}
