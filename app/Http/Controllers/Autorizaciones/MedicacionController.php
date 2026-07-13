<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\Medicacion;
use App\Services\ArchivoService;
use App\Services\RecordService;
use Illuminate\Http\Request;

class MedicacionController extends Controller
{
    public function __construct(private ArchivoService $archivos, private RecordService $records) {}

    public function index()
    {
        $medicaciones = Medicacion::with('afiliado')->where('ESTADO', 'PENDIENTE')->orderBy('ID', 'desc')->get();
        return view('autorizaciones.medicacion.index', compact('medicaciones'));
    }

    public function create()
    {
        return view('autorizaciones.medicacion.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NRO_DOC'    => 'required|string',
            'LOCALIDAD'  => 'required|string|max:50',
            'archivos'   => 'required|array|min:1',
            'archivos.*' => 'file|max:20480',
        ], [
            'archivos.required' => 'Adjuntá al menos un archivo para cargar la medicación.',
        ]);

        $afiliado = Afiliado::where('NRO_DOC', $request->NRO_DOC)->first();
        if ($afiliado && $afiliado->isBaja()) {
            return back()->withInput()
                ->with('error', "El afiliado {$afiliado->APELLIDO_NOMBRE} está dado de baja. No se pueden cargar medicaciones.");
        }

        // FECHA_AUTORIZADO es NOT NULL sin default en la tabla legacy — se setea vacío al cargar
        // y se completa recién en finalizar(), igual que hacía el legacy.
        $medicacion = Medicacion::create([
            'NRO_DOC'          => $request->NRO_DOC,
            'FECHA_ORDEN'      => now()->format('Y-m-d'),
            'LOCALIDAD'        => $request->LOCALIDAD,
            'ESTADO'           => 'PENDIENTE',
            'FECHA_CARGA'      => now()->format('Y-m-d H:i:s'),
            'FECHA_AUTORIZADO' => '',
        ]);

        $this->archivos->guardar($request->file('archivos'), $medicacion->ID, 'medicacion');
        $this->records->log('MEDICACION', $medicacion->ID, $medicacion->NRO_DOC, $medicacion->ESTADO);

        return redirect()->route('autorizaciones.medicacion')->with('success', 'Medicación cargada, pendiente de autorización.');
    }

    public function finalizar($id)
    {
        $medicacion = Medicacion::findOrFail($id);
        $medicacion->update([
            'ESTADO'           => 'AUTORIZADO',
            'FECHA_AUTORIZADO' => now()->format('Y-m-d'),
        ]);

        $this->records->log('MEDICACION', $medicacion->ID, $medicacion->NRO_DOC, $medicacion->ESTADO);

        return back()->with('success', 'Medicación autorizada.');
    }
}
