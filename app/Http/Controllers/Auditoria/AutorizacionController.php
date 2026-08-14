<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Mail\AutorizacionAprobada;
use App\Models\Afiliado;
use App\Models\Autorizacion;
use App\Services\ArchivoService;
use App\Services\AutorizacionInvalidationService;
use App\Services\MailRouterService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AutorizacionController extends Controller
{
    public function __construct(
        private ArchivoService $archivos,
        private RecordService $records,
        private AutorizacionInvalidationService $invalidacion,
    ) {}

    // Cola de trabajo: autorizaciones comunes cargadas por el rol "autorizaciones" que todavía
    // no pasaron por acá. No incluye AutUrgente (eso sigue siendo la cola separada de "urgentes")
    // ni las de DESTINO=SALUD_MENTAL — esas ya tienen su propio flujo de revisión completo en
    // SaludMental\AutorizacionController (con su propio criterio: recién ahí se elige prestador).
    public function index()
    {
        $pendientes = Autorizacion::pendientes()->where('DESTINO', '!=', 'SALUD_MENTAL')->oldest('ID_DOCUMENTO')->get();
        return view('auditoria.autorizaciones.index', compact('pendientes'));
    }

    public function show($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        $afiliado     = Afiliado::where('NRO_DOC', $autorizacion->NRO_DOC)->first();
        $archivos     = $this->archivos->listar($id, 'autorizacion');

        return view('auditoria.autorizaciones.show', compact('autorizacion', 'afiliado', 'archivos'));
    }

    public function aprobar($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        if ($autorizacion->ESTADO !== 'PENDIENTE') {
            return back()->with('error', 'Esta autorización ya fue revisada.');
        }

        if ($autorizacion->DESTINO === 'SALUD_MENTAL') {
            return back()->with('error', 'Las autorizaciones de salud mental se aprueban desde ese módulo, no desde acá.');
        }

        $user = Auth::user();
        $autorizacion->update([
            'ESTADO'           => 'FINALIZADO',
            'AUDITOR'          => $user->APEYNOM,
            'INICIALES'        => $user->INICIALES,
            'FECHA_AUTORIZADO' => now()->format('Y-m-d'),
        ]);

        $this->records->log('AUTORIZACIONES', $autorizacion->ID_DOCUMENTO, $autorizacion->NRO_DOC, $autorizacion->ESTADO);

        try {
            Mail::mailer('smtp_noreply')->to(MailRouterService::resolverDestinatario($autorizacion->DESTINO))
                ->send(new AutorizacionAprobada($autorizacion));
        } catch (\Exception $e) {
            Log::error('Email aprobación #' . $autorizacion->ID_DOCUMENTO . ': ' . $e->getMessage());
        }

        return redirect()->route('auditoria.autorizaciones')->with('success', 'Autorización aprobada.');
    }

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        if (!$this->invalidacion->invalidar($autorizacion, $request->motivo)) {
            return back()->with('error', 'Esta autorización ya fue invalidada/rechazada previamente.');
        }

        return redirect()->route('auditoria.autorizaciones')->with('success', 'Autorización rechazada.');
    }
}
