<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Mail\AutorizacionRechazada;
use App\Models\AutUrgente;
use App\Models\Afiliado;
use App\Models\Prestacion;
use App\Services\ArchivoService;
use App\Services\MailRouterService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AutUrgenteController extends Controller
{
    public function __construct(private ArchivoService $archivos, private RecordService $records) {}

    public function index()
    {
        $urgentes = AutUrgente::latest('ID_DOCUMENTO')->get();
        return view('auditoria.urgentes.index', compact('urgentes'));
    }

    public function create()
    {
        return view('auditoria.urgentes.create', [
            'prestaciones' => Prestacion::orderBy('DETALLE')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'archivos'    => 'required|array|min:1',
            'archivos.*'  => 'file|max:20480',
        ], [
            'archivos.required' => 'Adjuntá al menos un archivo para cargar la urgente.',
        ]);

        $afiliado = Afiliado::where('NRO_DOC', $request->NRO_DOC)->first();
        if ($afiliado && $afiliado->isBaja()) {
            return back()->withInput()
                ->with('error', "El afiliado {$afiliado->APELLIDO_NOMBRE} está dado de baja. No se pueden cargar autorizaciones urgentes.");
        }

        $user     = Auth::user();
        $archivos = $request->file('archivos', []);

        // Defaults para columnas NOT NULL sin default en la BD legacy.
        $defaults = [
            'ORIGEN' => '', 'DESTINO' => '',
            'IMPRESO' => '', 'PROFESIONAL' => '', 'MOTIVO_RECHAZO' => '', 'USER_RECHAZO' => '',
            'ESPECIFICACION' => '', 'ESPECIFICACION_PREST' => '',
        ];

        // Cualquier campo opcional que el usuario deje vacío en el form llega acá como null
        // (el middleware ConvertEmptyStringsToNull lo convierte), lo cual rompe contra estas
        // columnas legacy NOT NULL sin default — se normaliza null -> '' antes de guardar.
        $datos = collect($request->except('_token', 'FECHA_VENCIMIENTO', 'archivos'))
            ->map(fn ($v) => $v ?? '')
            ->all();

        // Igual que el legacy (auditoria/cargar_aut.php): la urgente exige adjunto y queda
        // autoaprobada al cargarla, sin un paso de "pendiente" posterior.
        $urgente = AutUrgente::create(array_merge($defaults, $datos, [
            'USER_ID' => (string) $user->id,
            'USERNAME' => $user->username,
            'INICIALES' => $user->INICIALES,
            'ESTADO' => 'FINALIZADO',
            'FECHA_CARGA' => now()->format('d/m/Y H:i'),
            'FECHA_AUTORIZADO' => now()->format('Y-m-d'),
            'AUDITOR' => $user->APEYNOM,
            'FECHA_VENCIMIENTO' => now()->addMonth()->format('Y-m-d'),
            'URGENTE' => 'SI',
        ]));

        $this->archivos->guardar($archivos, $urgente->ID_DOCUMENTO, 'urgente');
        $this->records->log('URGENTES', $urgente->ID_DOCUMENTO, $urgente->NRO_DOC, $urgente->ESTADO);

        return redirect()->route('auditoria.urgentes')->with('success', 'Autorización urgente cargada.');
    }

    public function show($id)
    {
        $urgente  = AutUrgente::findOrFail($id);
        $archivos = $this->archivos->listar($id, 'urgente');
        return view('auditoria.urgentes.show', compact('urgente', 'archivos'));
    }

    public function invalidar(Request $request, $id)
    {
        $urgente = AutUrgente::findOrFail($id);

        if (in_array($urgente->ESTADO, ['INVALIDADA', 'RECHAZADO'], true)) {
            return back()->with('error', 'Esta autorización ya fue invalidada/rechazada previamente.');
        }

        $urgente->update([
            'ESTADO' => 'INVALIDADA',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO' => auth()->user()->username,
        ]);
        $this->records->log('URGENTES', $urgente->ID_DOCUMENTO, $urgente->NRO_DOC, $urgente->ESTADO);

        // Mismo mail de rechazo que el resto de los módulos (AutorizacionInvalidationService) —
        // acá se dispara a mano porque el servicio está tipado contra el flujo de Autorizacion
        // y esta es la única invalidación de AutUrgente, no vale la pena generalizarlo por un
        // solo llamador más.
        try {
            Mail::mailer('smtp_noreply')->to(MailRouterService::resolverDestinatario($urgente->DESTINO))
                ->send(new AutorizacionRechazada($urgente));
        } catch (\Exception $e) {
            Log::error('Email rechazo urgente #' . $urgente->ID_DOCUMENTO . ': ' . $e->getMessage());
        }

        return back()->with('success', 'Autorización invalidada.');
    }

    public function edit($id)
    {
        $urgente = AutUrgente::findOrFail($id);

        // Mismo criterio que autorizaciones: solo un grupo reducido de usuarios habilitados
        // puede tocar una urgente ya finalizada.
        if (!Auth::user()->puedeEditarAutorizaciones()) {
            return view('auditoria.urgentes.edit-bloqueado', compact('urgente'));
        }

        return view('auditoria.urgentes.edit', [
            'urgente'      => $urgente,
            'prestaciones' => Prestacion::orderBy('DETALLE')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        abort_unless(Auth::user()->puedeEditarAutorizaciones(), 403, 'No tenés permiso para editar urgentes ya cargadas.');

        $urgente = AutUrgente::findOrFail($id);
        $user    = Auth::user();

        // Igual que el legacy (edit_aut_urgF.php): no es un edit puro, es un "re-finalizar" —
        // se recalculan fechas y se reemplaza el auditor por quien edita, no se preserva el original.
        $datos = collect($request->only([
            'FECHA_ORDEN', 'TITULO', 'ESPECIFICACION', 'TIPO_GESTION', 'DIAGNOSTICO',
            'ORIGEN', 'PRESTADOR', 'OBSERVACIONES', 'ESPECIFICACION_PREST', 'PROFESIONAL',
        ]))->map(fn ($v) => $v ?? '')->all();

        $urgente->update(array_merge($datos, [
            'ESTADO'            => 'FINALIZADO',
            'DESTINO'           => 'DEPARTAMENTO_MEDICO',
            'FECHA_CARGA'       => now()->format('d/m/Y H:i'),
            'FECHA_AUTORIZADO'  => now()->format('Y-m-d'),
            'FECHA_VENCIMIENTO' => now()->addMonth()->format('Y-m-d'),
            'USER_ID'           => (string) $user->id,
            'USERNAME'          => $user->username,
            'INICIALES'         => $user->INICIALES,
            'AUDITOR'           => $user->APEYNOM,
        ]));

        $this->records->log('URGENTES', $urgente->ID_DOCUMENTO, $urgente->NRO_DOC, $urgente->ESTADO);

        return redirect()->route('auditoria.urgentes.show', $id)->with('success', 'Urgente actualizada.');
    }
}
