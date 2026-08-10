<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Prospecto;
use Illuminate\Http\Request;

class ProspectoController extends Controller
{
    public function index(Request $request)
    {
        $query = Prospecto::query();

        if ($request->filled('prioridad')) {
            $query->where('prioridad', $request->prioridad);
        }

        if ($request->filled('fuente')) {
            $query->where('fuente', $request->fuente);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        } else {
            // Por defecto no mostrar los descartados, para no ensuciar la vista de trabajo diaria.
            $query->where('estado', '!=', 'descartado');
        }

        $prospectos = $query->orderByRaw("FIELD(prioridad, 'A', 'B', 'C')")
            ->orderBy('nombre')
            ->get();

        $conteos = [
            'total'     => Prospecto::count(),
            'sin_contactar' => Prospecto::where('estado', 'sin_contactar')->count(),
            'contactado'    => Prospecto::where('estado', 'contactado')->count(),
            'en_conversacion' => Prospecto::where('estado', 'en_conversacion')->count(),
            'convertido'    => Prospecto::where('estado', 'convertido')->count(),
        ];

        return view('superadmin.prospectos.index', compact('prospectos', 'conteos'));
    }

    public function update(Request $request, Prospecto $prospecto)
    {
        $request->validate([
            'estado' => 'required|in:'.implode(',', Prospecto::ESTADOS),
            'notas'  => 'nullable|string|max:2000',
        ]);

        $prospecto->estado = $request->estado;
        $prospecto->notas  = $request->notas;

        if ($request->estado !== 'sin_contactar' && !$prospecto->contactado_at) {
            $prospecto->contactado_at = now();
        }

        $prospecto->save();

        return back()->with('success', 'Prospecto actualizado.');
    }
}
