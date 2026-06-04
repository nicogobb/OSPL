<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;
use Illuminate\Http\Request;

class AutorizacionController extends Controller
{
    public function index()
    {
        $autorizaciones = Autorizacion::latest('ID_DOCUMENTO')->paginate(50);
        return view('admin.autorizaciones.index', compact('autorizaciones'));
    }

    public function show($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        return view('admin.autorizaciones.show', compact('autorizacion'));
    }

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        $autorizacion->update([
            'ESTADO' => 'invalidada',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO' => auth()->user()->username,
        ]);
        return back()->with('success', 'Autorización invalidada.');
    }
}
