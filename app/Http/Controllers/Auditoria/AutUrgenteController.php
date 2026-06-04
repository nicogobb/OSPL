<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\AutUrgente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutUrgenteController extends Controller
{
    public function index()
    {
        $urgentes = AutUrgente::latest('ID_DOCUMENTO')->paginate(30);
        return view('auditoria.urgentes.index', compact('urgentes'));
    }

    public function create()
    {
        return view('auditoria.urgentes.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        AutUrgente::create(array_merge($request->except('_token'), [
            'USER_ID' => $user->id,
            'USERNAME' => $user->username,
            'INICIALES' => $user->INICIALES,
            'ESTADO' => 'pendiente',
            'FECHA_CARGA' => now()->format('d/m/Y H:i'),
            'URGENTE' => 'SI',
        ]));
        return redirect()->route('auditoria.urgentes')->with('success', 'Autorización urgente cargada.');
    }

    public function show($id)
    {
        $urgente = AutUrgente::findOrFail($id);
        return view('auditoria.urgentes.show', compact('urgente'));
    }

    public function invalidar(Request $request, $id)
    {
        $urgente = AutUrgente::findOrFail($id);
        $urgente->update([
            'ESTADO' => 'rechazada',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO' => auth()->user()->username,
        ]);
        return back()->with('success', 'Autorización rechazada.');
    }
}
