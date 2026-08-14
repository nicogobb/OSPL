<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\LandingVisit;

class VisitaController extends Controller
{
    public function index()
    {
        $visitas = LandingVisit::with('prospecto')->latest()->paginate(50);

        $conteos = [
            'total' => LandingVisit::count(),
            'hoy'   => LandingVisit::whereDate('created_at', today())->count(),
            // Regex en PHP (no en SQL) porque el volumen es chico y así queda una sola fuente de
            // verdad para la heurística, compartida con la marca que se muestra por fila.
            'escaneos' => LandingVisit::get()->filter->pareceEscaneoAutomatico()->count(),
        ];

        return view('superadmin.visitas.index', compact('visitas', 'conteos'));
    }
}
