<?php

namespace App\Http\Controllers\Admin;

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
    private const DT_COLUMNS = ['ID_DOCUMENTO', 'NRO_DOC', 'TITULO', 'TIPO_GESTION', 'PRESTADOR', 'FECHA_CARGA', 'ESTADO'];

    public function index()
    {
        return view('admin.autorizaciones.index');
    }

    // Endpoint AJAX server-side para el DataTable (la tabla tiene decenas de miles de filas,
    // cargarlas todas de una en el HTML es demasiado lento).
    public function data(Request $request)
    {
        $query = Autorizacion::query();

        if ($search = trim((string) $request->input('search.value'))) {
            $query->where(function ($q) use ($search) {
                $q->where('NRO_DOC', 'like', "%{$search}%")
                  ->orWhere('TITULO', 'like', "%{$search}%")
                  ->orWhere('PRESTADOR', 'like', "%{$search}%")
                  ->orWhere('TIPO_GESTION', 'like', "%{$search}%")
                  ->orWhere('ESTADO', 'like', "%{$search}%");
            });
        }

        $recordsTotal    = Autorizacion::count();
        $recordsFiltered = (clone $query)->count();

        $orderCol   = (int) $request->input('order.0.column', 0);
        $orderField = self::DT_COLUMNS[$orderCol] ?? 'ID_DOCUMENTO';
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $rows = $query->orderBy($orderField, $orderDir)
            ->skip((int) $request->input('start', 0))
            ->take(min((int) $request->input('length', 50), 100))
            ->get();

        $data = $rows->map(fn (Autorizacion $a) => [
            'ID_DOCUMENTO' => $a->ID_DOCUMENTO,
            'NRO_DOC'      => e($a->NRO_DOC),
            'TITULO'       => e($a->TITULO),
            'TIPO_GESTION' => e($a->TIPO_GESTION),
            'PRESTADOR'    => e($a->PRESTADOR),
            'FECHA_CARGA'  => e($a->FECHA_CARGA),
            'ESTADO'       => e(strtoupper($a->ESTADO)),
            'estado_badge' => $a->ESTADO === 'FINALIZADO' ? 'success' : ($a->ESTADO === 'pendiente' ? 'warning text-dark' : 'secondary'),
            'show_url'     => route('admin.autorizaciones.show', $a->ID_DOCUMENTO),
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
        $autorizacion = Autorizacion::findOrFail($id);
        return view('admin.autorizaciones.show', compact('autorizacion'));
    }

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        if (in_array($autorizacion->ESTADO, ['INVALIDADA', 'RECHAZADO'], true)) {
            return back()->with('error', 'Esta autorización ya fue invalidada/rechazada previamente.');
        }

        $autorizacion->update([
            'ESTADO' => 'INVALIDADA',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO' => auth()->user()->username,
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
