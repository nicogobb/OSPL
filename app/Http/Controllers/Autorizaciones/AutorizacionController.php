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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AutorizacionController extends Controller
{
    public function __construct(private ArchivoService $archivos) {}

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

        $aut = Autorizacion::create([
            'TITULO'              => $request->TITULO,
            'DESCRIPCION'         => $request->DESCRIPCION ?? '',
            'NRO_DOC'             => $request->NRO_DOC,
            'FECHA_CARGA'         => now()->format('Y-m-d H:i:s'),
            'FECHA_ORDEN'         => $request->FECHA_ORDEN,
            'FECHA_VENCIMIENTO'   => $request->FECHA_VENCIMIENTO,
            'TIPO_GESTION'        => $request->TIPO_GESTION,
            'FECHA_AUTORIZADO'    => '',
            'AUDITOR'             => '',
            'INICIALES'           => $user->INICIALES,
            'ESTADO'              => 'pendiente',
            'USER_ID'             => (string) $user->id,
            'USERNAME'            => $user->username,
            'ORIGEN'              => $request->ORIGEN ?? '',
            'DESTINO'             => $request->DESTINO ?? 'DEPARTAMENTO_MEDICO',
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

        // TODO: habilitar cuando esté configurado MAIL_PASSWORD en .env
        // try {
        //     $destinatario = MailRouterService::resolverDestinatario($aut->DESTINO);
        //     Mail::to($destinatario)->send(new AutorizacionCreada($aut, $afiliado));
        // } catch (\Exception $e) {
        //     Log::error('Email error autorizacion #' . $aut->ID_DOCUMENTO . ': ' . $e->getMessage());
        // }

        if ($request->hasFile('archivos')) {
            $this->archivos->guardar($request->file('archivos'), $aut->ID_DOCUMENTO, 'autorizacion');
        }

        return redirect()->route('autorizaciones.show', $aut->ID_DOCUMENTO)
                         ->with('success', 'Autorización #' . $aut->ID_DOCUMENTO . ' creada correctamente.');
    }

    public function show($id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        $afiliado     = Afiliado::where('NRO_DOC', $autorizacion->NRO_DOC)->first();
        $archivos     = $this->archivos->listar($id, 'autorizacion');
        return view('autorizaciones.autorizacion.show', compact('autorizacion', 'afiliado', 'archivos'));
    }

    public function edit($id)
    {
        return view('autorizaciones.autorizacion.edit', [
            'autorizacion'  => Autorizacion::findOrFail($id),
            'prestadores'   => Prestador::orderBy('NOMBRE')->get(),
            'prestaciones'  => Prestacion::orderBy('DETALLE')->get(),
            'profesionales' => Profesional::orderBy('NOMBRE')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        Autorizacion::findOrFail($id)->update($request->except('_token', '_method'));
        return redirect()->route('autorizaciones.show', $id)->with('success', 'Autorización actualizada.');
    }

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        $autorizacion->update([
            'ESTADO'         => 'rechazada',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO'   => auth()->user()->username,
        ]);
        // TODO: habilitar cuando esté configurado MAIL_PASSWORD en .env
        // try {
        //     Mail::to(MailRouterService::resolverDestinatario($autorizacion->DESTINO))
        //         ->send(new AutorizacionRechazada($autorizacion));
        // } catch (\Exception $e) {
        //     Log::error('Email rechazo #' . $id . ': ' . $e->getMessage());
        // }
        return back()->with('success', 'Autorización rechazada.');
    }
}
