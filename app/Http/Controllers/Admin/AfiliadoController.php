<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use Illuminate\Http\Request;

class AfiliadoController extends Controller
{
    public function index()
    {
        $afiliados = Afiliado::orderBy('APELLIDO_NOMBRE')->get();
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

        $data = collect($request->except('_token', '_method'))
            ->map(fn($v) => $v ?? '')
            ->all();

        $afiliado->update($data);
        return redirect()->route('admin.afiliados.show', $id)->with('success', 'Afiliado actualizado.');
    }

    public function darDeBaja($id)
    {
        $afiliado = Afiliado::findOrFail($id);
        $afiliado->update(['ESTADO' => 'BAJA']);
        return back()->with('success', "Afiliado {$afiliado->APELLIDO_NOMBRE} dado de baja.");
    }

    public function reactivar($id)
    {
        $afiliado = Afiliado::findOrFail($id);
        $afiliado->update(['ESTADO' => 'ACTIVO']);
        return back()->with('success', "Afiliado {$afiliado->APELLIDO_NOMBRE} reactivado.");
    }

    public function destroy($id)
    {
        Afiliado::findOrFail($id)->delete();
        return redirect()->route('admin.afiliados')->with('success', 'Afiliado eliminado del sistema.');
    }
}
