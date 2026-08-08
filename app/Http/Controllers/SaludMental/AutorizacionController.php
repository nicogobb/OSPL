<?php

namespace App\Http\Controllers\SaludMental;

use App\Http\Controllers\Controller;
use App\Mail\AutorizacionRechazada;
use App\Models\Afiliado;
use App\Models\Autorizacion;
use App\Models\Prestador;
use App\Services\MailRouterService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AutorizacionController extends Controller
{
    public function __construct(private RecordService $records) {}

    public function index()
    {
        $autorizaciones = Autorizacion::whereIn('ESTADO', ['pendiente', 'PENDIENTE'])
            ->where('DESTINO', 'SALUD_MENTAL')
            ->latest('ID_DOCUMENTO')
            ->get();

        return view('saludmental.autorizaciones.index', compact('autorizaciones'));
    }

    // Todas las acciones sobre una autorizacion puntual estan acotadas a DESTINO=SALUD_MENTAL -
    // sin esto, un usuario de este modulo podia operar (autorizar/rechazar/invalidar) sobre
    // cualquier autorizacion del tenant, no solo las de salud mental.
    private function buscarAutorizacion($id): Autorizacion
    {
        return Autorizacion::where('DESTINO', 'SALUD_MENTAL')->findOrFail($id);
    }

    public function show($id)
    {
        $autorizacion = $this->buscarAutorizacion($id);
        $afiliado = Afiliado::where('NRO_DOC', $autorizacion->NRO_DOC)->first();
        return view('saludmental.autorizaciones.show', compact('autorizacion', 'afiliado'));
    }

    public function edit($id)
    {
        $autorizacion = $this->buscarAutorizacion($id);
        $afiliado = Afiliado::where('NRO_DOC', $autorizacion->NRO_DOC)->first();
        $prestadores = Prestador::orderBy('NOMBRE')->get();
        return view('saludmental.autorizaciones.edit', compact('autorizacion', 'afiliado', 'prestadores'));
    }

    public function update(Request $request, $id)
    {
        $autorizacion = $this->buscarAutorizacion($id);
        $accion = $request->input('accion');

        if ($accion === 'autorizar') {
            $request->validate(['PRESTADOR' => 'required|string']);

            $autorizacion->update([
                'ESTADO'           => 'AUTORIZADO',
                'PRESTADOR'        => $request->PRESTADOR,
                'FECHA_AUTORIZADO' => now()->format('Y-m-d'),
                'FECHA_VENCIMIENTO'=> now()->addMonth()->format('Y-m-d'),
                'AUDITOR'          => auth()->user()->APEYNOM,
                'INICIALES'        => auth()->user()->INICIALES,
            ]);

            return redirect()->route('saludmental.autorizaciones')
                ->with('success', "Autorización #{$id} autorizada correctamente.");
        }

        if ($accion === 'rechazar') {
            $request->validate(['MOTIVO_RECHAZO' => 'required|string|max:500']);

            $autorizacion->update([
                'ESTADO'         => 'RECHAZADO',
                'MOTIVO_RECHAZO' => $request->MOTIVO_RECHAZO,
                'USER_RECHAZO'   => auth()->user()->username,
            ]);

            return redirect()->route('saludmental.autorizaciones')
                ->with('success', "Autorización #{$id} rechazada.");
        }

        return back()->with('error', 'Acción no válida.');
    }

    public function invalidar(Request $request, $id)
    {
        $autorizacion = $this->buscarAutorizacion($id);

        if (in_array($autorizacion->ESTADO, ['INVALIDADA', 'RECHAZADO'], true)) {
            return back()->with('error', 'Esta autorización ya fue invalidada/rechazada previamente.');
        }

        $autorizacion->update([
            'ESTADO'         => 'INVALIDADA',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO'   => auth()->user()->username,
        ]);
        $this->records->log('AUTORIZACIONES', $autorizacion->ID_DOCUMENTO, $autorizacion->NRO_DOC, $autorizacion->ESTADO);

        try {
            Mail::to(MailRouterService::resolverDestinatario($autorizacion->DESTINO))
                ->send(new AutorizacionRechazada($autorizacion));
        } catch (\Exception $e) {
            Log::error('Email rechazo #' . $id . ': ' . $e->getMessage());
        }

        return back()->with('success', 'Autorización invalidada.');
    }
}
