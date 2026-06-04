<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use Illuminate\Http\Request;

class AfiliadoController extends Controller
{
    public function index()
    {
        $afiliados = Afiliado::orderBy('APELLIDO_NOMBRE')->paginate(50);
        return view('admin.afiliados.index', compact('afiliados'));
    }

    public function show($id)
    {
        $afiliado = Afiliado::findOrFail($id);
        return view('admin.afiliados.show', compact('afiliado'));
    }

    public function edit($id)
    {
        $afiliado = Afiliado::findOrFail($id);
        return view('admin.afiliados.edit', compact('afiliado'));
    }

    public function update(Request $request, $id)
    {
        $afiliado = Afiliado::findOrFail($id);
        $afiliado->update($request->except('_token', '_method'));
        return redirect()->route('admin.afiliados.show', $id)->with('success', 'Afiliado actualizado.');
    }

    public function destroy($id)
    {
        Afiliado::findOrFail($id)->delete();
        return redirect()->route('admin.afiliados')->with('success', 'Afiliado dado de baja.');
    }
}
