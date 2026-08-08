<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Mail\AutorizacionCreada;
use App\Mail\AutorizacionRechazada;
use App\Models\Autorizacion;
use App\Models\Afiliado;
use App\Models\Prestador;
use App\Models\Prestacion;
use App\Models\Profesional;
use App\Services\ArchivoService;
use App\Services\MailRouterService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AutorizacionController extends Controller
{
    public function __construct(private ArchivoService $archivos, private RecordService $records) {}

    public function create()
    {
        return view('autorizaciones.autorizacion.create', [
            'prestadores'   => Prestador::orderBy('NOMBRE')->get(),
            'prestaciones'  => Prestacion::orderBy('DETALLE')->get(),
            'profesionales' => Profesional::orderBy('NOMBRE')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'NRO_DOC'           => 'required|string',
            'TITULO'            => 'required|string|max:150',
            'TIPO_GESTION'      => 'required|string',
            'FECHA_ORDEN'       => 'required|string',
            'FECHA_VENCIMIENTO' => 'required|string',
            'PRESTADOR'         => 'required|string',
        ]);

        $afiliado = Afiliado::where('NRO_DOC', $request->NRO_DOC)->first();
        if ($afiliado && $afiliado->isBaja()) {
            return back()->withInput()
                ->with('error', "El afiliado {$afiliado->APELLIDO_NOMBRE} está dado de baja. No se pueden cargar autorizaciones.");
        }

        $user = Auth::user();

        // Igual que el sistema legacy: la orden queda autoaprobada al cargarla
        // (el usuario del rol "autorizaciones" es quien la autoriza en el momento).
        $aut = Autorizacion::create([
            'TITULO'              => $request->TITULO,
            'DESCRIPCION'         => $request->DESCRIPCION ?? '',
            'NRO_DOC'             => $request->NRO_DOC,
            'FECHA_CARGA'         => now()->format('Y-m-d H:i:s'),
            'FECHA_ORDEN'         => $request->FECHA_ORDEN,
            'FECHA_VENCIMIENTO'   => $request->FECHA_VENCIMIENTO,
            'TIPO_GESTION'        => $request->TIPO_GESTION,
            'FECHA_AUTORIZADO'    => now()->format('Y-m-d'),
            'AUDITOR'             => $user->APEYNOM,
            'INICIALES'           => $user->INICIALES,
            'ESTADO'              => 'FINALIZADO',
            'USER_ID'             => (string) $user->id,
            'USERNAME'            => $user->username,
            'ORIGEN'              => $request->ORIGEN ?? '',
            'DESTINO'             => $request->DESTINO ?? (app('tenancy')->current()?->defaultDestino() ?? 'DEPARTAMENTO_MEDICO'),
            'PRESTADOR'           => $request->PRESTADOR,
            'IMPRESO'             => 'NO',
            'DIAGNOSTICO'         => $request->DIAGNOSTICO ?? '',
            'PROFESIONAL'         => $request->PROFESIONAL ?? '',
            'MOTIVO_RECHAZO'      => '',
            'USER_RECHAZO'        => '',
            'ESPECIFICACION'      => $request->ESPECIFICACION ?? '',
            'ESPECIFICACION_PREST'=> $request->ESPECIFICACION_PREST ?? '',
            'OBSERVACIONES'       => $request->OBSERVACIONES ?? '',
            'URGENTE'             => $request->URGENTE ?? 'NO',
        ]);

        $afiliado = Afiliado::where('NRO_DOC', $aut->NRO_DOC)->first();

        try {
            $destinatario = MailRouterService::resolverDestinatario($aut->DESTINO);
            Mail::to($destinatario)->send(new AutorizacionCreada($aut, $afiliado));
        } catch (\Exception $e) {
            Log::error('Email error autorizacion #' . $aut->ID_DOCUMENTO . ': ' . $e->getMessage());
        }

        if ($request->hasFile('archivos')) {
            $this->archivos->guardar($request->file('archivos'), $aut->ID_DOCUMENTO, 'autorizacion');
        }

        $this->records->log('AUTORIZACIONES', $aut->ID_DOCUMENTO, $aut->NRO_DOC, $aut->ESTADO);

        return redirect()->route('autorizaciones.show', $aut->ID_DOCUMENTO)
                         ->with('success', 'Autorización #' . $aut->ID_DOCUMENTO . ' creada correctamente.');
    }

    public function show($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        $afiliado     = Afiliado::where('NRO_DOC', $autorizacion->NRO_DOC)->first();
        $archivos     = $this->archivos->listar($id, 'autorizacion');

        $tenant             = app('tenancy')->current();
        $tenantsConveniados = $tenant ? $tenant->tenantsConveniados() : collect();
        $derivaciones       = \App\Models\Derivacion::where('autorizacion_id', $id)->latest()->get();

        return view('autorizaciones.autorizacion.show', compact(
            'autorizacion', 'afiliado', 'archivos', 'tenantsConveniados', 'derivaciones'
        ));
    }

    public function derivar(Request $request, $id)
    {
        $request->validate([
            'tenant_destino_id' => 'required|integer',
            'observaciones'     => 'nullable|string|max:1000',
        ]);

        $autorizacion = Autorizacion::findOrFail($id);
        $afiliado     = Afiliado::where('NRO_DOC', $autorizacion->NRO_DOC)->first();
        $tenantOrigen = app('tenancy')->current();

        $tenantDestino = $tenantOrigen->tenantsConveniados()
            ->firstWhere('id', (int) $request->tenant_destino_id);

        if (!$tenantDestino) {
            return back()->with('error', 'Ese tenant no tiene un convenio activo con vos, no se pudo derivar.');
        }

        $destinoEmail = $tenantDestino->config('mail.from_address');
        if (!$destinoEmail) {
            return back()->with('error', "\"{$tenantDestino->name}\" no tiene un email de contacto configurado — pedile al superadmin que lo complete antes de derivar.");
        }

        \App\Models\Derivacion::create([
            'autorizacion_id'       => $autorizacion->ID_DOCUMENTO,
            'tenant_destino_id'     => $tenantDestino->id,
            'tenant_destino_nombre' => $tenantDestino->name,
            'observaciones'         => $request->observaciones,
            'derivado_por'          => Auth::user()->username ?? null,
        ]);

        try {
            Mail::to($destinoEmail)->send(new \App\Mail\AutorizacionDerivada(
                $autorizacion, $afiliado, $tenantOrigen, $request->observaciones
            ));
        } catch (\Throwable $e) {
            Log::error("Derivación #{$autorizacion->ID_DOCUMENTO} a {$tenantDestino->slug}: fallo el mail — " . $e->getMessage());
            return redirect()->route('autorizaciones.show', $id)
                ->with('success', "Derivación guardada, pero el mail a \"{$tenantDestino->name}\" falló — avisales por otro medio.");
        }

        return redirect()->route('autorizaciones.show', $id)
            ->with('success', "Autorización derivada a \"{$tenantDestino->name}\" y notificada por mail.");
    }

    public function edit($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        // Igual que el legacy: una vez cargada, la orden queda finalizada y solo un grupo
        // reducido de usuarios habilitados puede editarla (el resto debe invalidar + recargar).
        if (!Auth::user()->puedeEditarAutorizaciones()) {
            return view('autorizaciones.autorizacion.edit-bloqueado', compact('autorizacion'));
        }

        return view('autorizaciones.autorizacion.edit', [
            'autorizacion'  => $autorizacion,
            'prestadores'   => Prestador::orderBy('NOMBRE')->get(),
            'prestaciones'  => Prestacion::orderBy('DETALLE')->get(),
            'profesionales' => Profesional::orderBy('NOMBRE')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        abort_unless(Auth::user()->puedeEditarAutorizaciones(), 403, 'No tenés permiso para editar autorizaciones ya cargadas.');

        // ConvertEmptyStringsToNull convierte cualquier campo vacío del form a null antes de
        // llegar acá — varias columnas de esta tabla legacy son NOT NULL sin default (ej.
        // OBSERVACIONES, DIAGNOSTICO, FECHA_ORDEN), así que hay que normalizar de vuelta a ''
        // antes del update() o MySQL tira Integrity constraint violation.
        $data = collect($request->except('_token', '_method'))
            ->map(fn ($v) => $v ?? '')
            ->all();

        Autorizacion::findOrFail($id)->update($data);
        return redirect()->route('autorizaciones.show', $id)->with('success', 'Autorización actualizada.');
    }

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        if (in_array($autorizacion->ESTADO, ['INVALIDADA', 'RECHAZADO'], true)) {
            return back()->with('error', 'Esta autorización ya fue invalidada/rechazada previamente.');
        }

        $autorizacion->update([
            'ESTADO'         => 'INVALIDADA',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO'   => auth()->user()->username,
        ]);
        try {
            Mail::to(MailRouterService::resolverDestinatario($autorizacion->DESTINO))
                ->send(new AutorizacionRechazada($autorizacion));
        } catch (\Exception $e) {
            Log::error('Email rechazo #' . $id . ': ' . $e->getMessage());
        }
        $this->records->log('AUTORIZACIONES', $autorizacion->ID_DOCUMENTO, $autorizacion->NRO_DOC, $autorizacion->ESTADO);
        return back()->with('success', 'Autorización rechazada.');
    }
}
