<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Models\Patologia;
use Illuminate\Http\Request;

class PatologiaController extends Controller
{
    public function index()
    {
        $patologias = Patologia::orderBy('id', 'desc')->get();
        return view('autorizaciones.patologias.index', compact('patologias'));
    }

    public function create()
    {
        return view('autorizaciones.patologias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha_nacimiento' => 'required|string|max:500',
            'sexo'             => 'required|string|max:500',
            'edad'             => 'required|integer',
            'localidad'        => 'required|string|max:500',
            'provincia'        => 'required|string|max:500',
            'fecha_cronicidad' => 'nullable|string|max:500',
            'patologia'        => 'required|string|max:500',
            'medicamentos'     => 'nullable|string|max:500',
            'presentacion'     => 'nullable|string|max:500',
            'fecha_receta'     => 'nullable|string|max:500',
        ]);

        // La tabla legacy tiene todas estas columnas NOT NULL sin default — se arma un array
        // de defaults antes de mezclar con el request para no depender de que el form mande
        // siempre todos los campos (mismo patrón que autorizaciones/traslados/urgentes).
        $defaults = [
            'fecha_nacimiento' => '', 'sexo' => '', 'edad' => 0, 'localidad' => '', 'provincia' => '',
            'fecha_cronicidad' => '', 'patologia' => '', 'medicamentos' => '', 'presentacion' => '', 'fecha_receta' => '',
        ];

        $datos = collect($request->only(array_keys($defaults)))->map(fn ($v) => $v ?? '')->all();

        Patologia::create(array_merge($defaults, $datos));

        return redirect()->route('autorizaciones.patologias')->with('success', 'Patología registrada.');
    }
}
