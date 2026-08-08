<?php

namespace App\Http\Controllers\Comun;

use App\Http\Controllers\Controller;
use App\Mail\AutorizacionRechazada;
use App\Models\Afiliado;
use App\Models\Autorizacion;
use App\Models\HistoriaClinica;
use App\Services\MailRouterService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AfiliadoController extends Controller
{
    public function __construct(private RecordService $records) {}

    public function index(Request $request)
    {
        $termino = $request->get('q', '');
        $afiliados = collect();

        if (strlen($termino) >= 2) {
            $afiliados = Afiliado::buscar($termino)->limit(30)->get();
        }

        return view('comun.afiliados.index', compact('afiliados', 'termino'));
    }

    public function show($cuil_titular)
    {
        $titular = Afiliado::where('CUIL_TITULAR', $cuil_titular)
            ->where('PARENTESCO', 'TITULAR')
            ->firstOrFail();

        $adherentes = Afiliado::where('CUIL_TITULAR', $cuil_titular)
            ->where('PARENTESCO', '!=', 'TITULAR')
            ->get();

        return view('comun.afiliados.show', compact('titular', 'adherentes'));
    }

    public function autorizaciones($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $autorizaciones = Autorizacion::where('NRO_DOC', $nro_doc)
            ->whereIn('ESTADO', ['FINALIZADO', 'AUTORIZADO', 'RECHAZADO', 'INVALIDADA'])
            ->orderByDesc('ID_DOCUMENTO')
            ->get();

        return view('comun.afiliados.autorizaciones', compact('afiliado', 'autorizaciones'));
    }

    public function hc($nro_doc)
    {
        $afiliado = Afiliado::where('NRO_DOC', $nro_doc)->firstOrFail();
        $historias = HistoriaClinica::where('NRO_DOC', $nro_doc)
            ->orderByDesc('ID')
            ->get();

        return view('comun.afiliados.hc', compact('afiliado', 'historias'));
    }

    public function hcStore(Request $request)
    {
        $request->validate([
            'NRO_DOC'      => 'required|string',
            'observaciones'=> 'nullable|string|max:1000',
            'archivo'      => 'nullable|array',
            'archivo.*'    => 'file|max:10240',
        ]);

        $afiliado = Afiliado::where('NRO_DOC', $request->NRO_DOC)->firstOrFail();

        $hc = HistoriaClinica::create([
            'NRO_DOC'      => $request->NRO_DOC,
            'OBSERVACIONES'=> $request->observaciones ?? '',
            'FECHA_CARGA'  => now()->format('Y-m-d H:i:s'),
            'USER_ID'      => auth()->user()->APEYNOM,
        ]);

        if ($request->hasFile('archivo')) {
            $dir = "autorizaciones/hc/{$hc->ID}";
            foreach ($request->file('archivo') as $file) {
                $nombre = $hc->ID . ' - ' . $file->getClientOriginalName();
                Storage::disk('tenant')->putFileAs($dir, $file, $nombre);
            }
        }

        return redirect()->route('comun.afiliados.hc', $request->NRO_DOC)
            ->with('success', 'Historia clínica cargada correctamente.');
    }

    public function invalidarForm($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        if ($autorizacion->USERNAME !== auth()->user()->username) {
            abort(403, 'Solo podés invalidar autorizaciones que cargaste vos.');
        }

        return view('comun.autorizaciones.invalidar', compact('autorizacion'));
    }

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        if ($autorizacion->USERNAME !== auth()->user()->username) {
            abort(403, 'Solo podés invalidar autorizaciones que cargaste vos.');
        }

        if (in_array($autorizacion->ESTADO, ['INVALIDADA', 'RECHAZADO'], true)) {
            return back()->with('error', 'Esta autorización ya fue invalidada/rechazada previamente.');
        }

        $request->validate(['motivo_invalidacion' => 'required|string|max:500']);

        $autorizacion->update([
            'ESTADO'         => 'INVALIDADA',
            'MOTIVO_RECHAZO' => $request->motivo_invalidacion,
            'USER_RECHAZO'   => auth()->user()->username,
        ]);

        $this->records->log('AUTORIZACIONES', $autorizacion->ID_DOCUMENTO, $autorizacion->NRO_DOC, $autorizacion->ESTADO);

        try {
            Mail::to(MailRouterService::resolverDestinatario($autorizacion->DESTINO))
                ->send(new AutorizacionRechazada($autorizacion));
        } catch (\Exception $e) {
            Log::error('Email rechazo #' . $id . ': ' . $e->getMessage());
        }

        return redirect()->route('comun.afiliados.autorizaciones', $autorizacion->NRO_DOC)
            ->with('success', 'Autorización invalidada correctamente.');
    }

    public function verificar(Request $request)
    {
        $afiliado = null;
        $buscado  = false;

        if ($request->isMethod('post')) {
            $request->validate(['nro_doc' => 'required|string']);
            $buscado  = true;
            $afiliado = Afiliado::where('NRO_DOC', $request->nro_doc)->first();
        }

        return view('comun.afiliados.verificar', compact('afiliado', 'buscado'));
    }
}
