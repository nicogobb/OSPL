<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\HistoriaClinica;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function hc($id)
    {
        $afiliado = Afiliado::findOrFail($id);
        $historias = HistoriaClinica::where('NRO_DOC', $afiliado->NRO_DOC)
            ->orderByDesc('ID')
            ->get();

        return view('admin.afiliados.hc', compact('afiliado', 'historias'));
    }

    public function hcStore(Request $request, $id)
    {
        $afiliado = Afiliado::findOrFail($id);

        $request->validate([
            'observaciones' => 'nullable|string|max:1000',
            'archivo'       => 'nullable|array',
            'archivo.*'     => 'file|max:10240',
        ]);

        $hc = HistoriaClinica::create([
            'NRO_DOC'       => $afiliado->NRO_DOC,
            'OBSERVACIONES' => $request->observaciones ?? '',
            'FECHA_CARGA'   => now()->format('Y-m-d H:i:s'),
            'USER_ID'       => auth()->user()->APEYNOM,
        ]);

        if ($request->hasFile('archivo')) {
            $dir = "autorizaciones/hc/{$hc->ID}";
            foreach ($request->file('archivo') as $file) {
                $nombre = $hc->ID . ' - ' . $file->getClientOriginalName();
                Storage::disk('tenant')->putFileAs($dir, $file, $nombre);
            }
        }

        return redirect()->route('admin.afiliados.hc', $id)->with('success', 'Historia clínica cargada correctamente.');
    }
}
