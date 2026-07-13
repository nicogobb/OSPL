<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\AutUrgente;
use App\Models\Autorizacion;
use App\Models\HistoriaClinica;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AfiliadoController extends Controller
{
    public function index()
    {
        return view('auditoria.afiliados.index');
    }

    public function show($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $autorizaciones = Autorizacion::where('NRO_DOC', $nro_doc)->latest('ID_DOCUMENTO')->get();
        $urgentes = AutUrgente::where('NRO_DOC', $nro_doc)->latest('ID_DOCUMENTO')->get();

        return view('auditoria.afiliados.show', compact('afiliado', 'autorizaciones', 'urgentes'));
    }

    public function edit($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        return view('auditoria.afiliados.edit', compact('afiliado'));
    }

    public function update(Request $request, $nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();

        $data = collect($request->only([
            'APELLIDO_NOMBRE', 'DEPARTAMENTO', 'DOMICILIO', 'TELEFONO',
            'CELULAR', 'CELULAR2', 'EMAIL', 'FECHA_NACIMIENTO',
        ]))->map(fn ($v) => $v ?? '')->all();

        $data['FECHA_EDICION'] = now()->format('d/m/Y');

        $afiliado->update($data);

        return redirect()->route('auditoria.afiliados.show', $nro_doc)->with('success', 'Afiliado actualizado.');
    }

    public function hc($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $historias = HistoriaClinica::where('NRO_DOC', $nro_doc)->orderByDesc('ID')->get();

        return view('auditoria.afiliados.hc', compact('afiliado', 'historias'));
    }

    public function hcStore(Request $request, $nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();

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

        return redirect()->route('auditoria.afiliados.hc', $nro_doc)->with('success', 'Historia clínica cargada correctamente.');
    }
}
