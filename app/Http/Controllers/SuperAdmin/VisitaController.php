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
            'total'          => LandingVisit::count(),
            'con_prospecto'  => LandingVisit::whereNotNull('prospecto_id')->count(),
            'hoy'            => LandingVisit::whereDate('created_at', today())->count(),
        ];

        return view('superadmin.visitas.index', compact('visitas', 'conteos'));
    }
}
