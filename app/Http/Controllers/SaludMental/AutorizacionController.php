<?php

namespace App\Http\Controllers\SaludMental;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;

class AutorizacionController extends Controller
{
    public function index()
    {
        $autorizaciones = Autorizacion::latest('ID_DOCUMENTO')->paginate(30);
        return view('saludmental.autorizaciones.index', compact('autorizaciones'));
    }

    public function show($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        return view('saludmental.autorizaciones.show', compact('autorizacion'));
    }

    public function edit($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        return view('saludmental.autorizaciones.edit', compact('autorizacion'));
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        Autorizacion::findOrFail($id)->update($request->except('_token', '_method'));
        return redirect()->route('saludmental.autorizaciones.show', $id)->with('success', 'Actualizado.');
    }
}
