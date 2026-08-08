<?php

namespace App\Http\Controllers\Liquidaciones;

use App\Http\Controllers\Controller;
use App\Mail\AutorizacionRechazada;
use App\Models\Autorizacion;
use App\Services\MailRouterService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AutorizacionController extends Controller
{
    public function __construct(private RecordService $records) {}

    // Columnas en el mismo orden que la definición `columns` del DataTable en la vista
    // (2 = Paciente y 7 = Acciones no son ordenables, no tienen columna propia)
    private const DT_COLUMNS = [
        0 => 'ID_DOCUMENTO', 1 => 'NRO_DOC', 3 => 'TITULO',
        4 => 'PRESTADOR', 5 => 'FECHA_AUTORIZADO', 6 => 'AUDITOR',
    ];

    public function index()
    {
        return view('liquidaciones.autorizaciones.index');
    }

    // Endpoint AJAX server-side para el DataTable — mismo motivo que admin.autorizaciones.data:
    // esta tabla comparte las mismas 44k+ filas con ESTADO FINALIZADO/AUTORIZADO.
    public function data(Request $request)
    {
        $base = fn () => Autorizacion::whereIn('ESTADO', ['FINALIZADO', 'AUTORIZADO']);

        $query = $base();

        if ($prestador = trim((string) $request->input('prestador'))) {
            $query->where('PRESTADOR', 'like', "%{$prestador}%");
        }
        if ($desde = $request->input('desde')) {
            $query->where('FECHA_AUTORIZADO', '>=', $desde);
        }
        if ($hasta = $request->input('hasta')) {
            $query->where('FECHA_AUTORIZADO', '<=', $hasta);
        }

        $recordsTotal = $base()->count();

        if ($search = trim((string) $request->input('search.value'))) {
            $query->where(function ($q) use ($search) {
                $q->where('NRO_DOC', 'like', "%{$search}%")
                  ->orWhere('TITULO', 'like', "%{$search}%")
                  ->orWhere('PRESTADOR', 'like', "%{$search}%")
                  ->orWhere('AUDITOR', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count();

        $orderCol   = (int) $request->input('order.0.column', 0);
        $orderField = self::DT_COLUMNS[$orderCol] ?? 'ID_DOCUMENTO';
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $rows = $query->with('afiliado')
            ->orderBy($orderField, $orderDir)
            ->skip((int) $request->input('start', 0))
            ->take(min((int) $request->input('length', 50), 100))
            ->get();

        $data = $rows->map(fn (Autorizacion $a) => [
            'ID_DOCUMENTO'     => $a->ID_DOCUMENTO,
            'NRO_DOC'          => e($a->NRO_DOC),
            'APELLIDO_NOMBRE'  => e($a->afiliado->APELLIDO_NOMBRE ?? '—'),
            'TITULO'           => e($a->TITULO),
            'PRESTADOR'        => e($a->PRESTADOR),
            'FECHA_AUTORIZADO' => e($a->FECHA_AUTORIZADO),
            'AUDITOR'          => e($a->AUDITOR),
            'show_url'         => route('liquidaciones.autorizaciones.show', $a->ID_DOCUMENTO),
        ]);

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    public function show($id)
    {
        $autorizacion = Autorizacion::with('afiliado')->findOrFail($id);
        return view('liquidaciones.autorizaciones.show', compact('autorizacion'));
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
