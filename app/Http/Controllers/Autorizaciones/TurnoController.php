<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Models\Afiliado;
use App\Models\Turno;
use App\Services\ArchivoService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TurnoController extends Controller
{
    public function __construct(private ArchivoService $archivos, private RecordService $records) {}

    public function index()
    {
        $turnos = Turno::where('ESTADO', 'pendiente')->orderBy('id', 'desc')->get();
        return view('autorizaciones.turnos.index', compact('turnos'));
    }

    public function create()
    {
        return view('autorizaciones.turnos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nro_doc'     => 'required|string',
            'practica'    => 'required|string|max:255',
            'profesional' => 'nullable|string|max:255',
            'dia'         => 'nullable|string|max:255',
            'hora'        => 'nullable|string|max:255',
            'email'       => 'nullable|email|max:255',
            'archivos'    => 'required|array|min:1',
            'archivos.*'  => 'file|max:20480',
        ], [
            'archivos.required' => 'Adjuntá al menos un archivo para cargar el turno.',
        ]);

        $afiliado = Afiliado::where('NRO_DOC', $request->nro_doc)->first();
        if ($afiliado && $afiliado->isBaja()) {
            return back()->withInput()
                ->with('error', "El afiliado {$afiliado->APELLIDO_NOMBRE} está dado de baja. No se pueden cargar turnos.");
        }

        $user = Auth::user();

        $turno = Turno::create([
            'nro_doc'     => $request->nro_doc,
            'practica'    => $request->practica,
            'profesional' => $request->profesional ?? '',
            'dia'         => $request->dia ?? '',
            'hora'        => $request->hora ?? '',
            'username'    => $user->username,
            'user_id'     => (string) $user->id,
            'descripcion' => $request->descripcion ?? '',
            'email'       => $request->email ?? '',
            'ESTADO'      => 'pendiente',
            'FECHA_CARGA' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->archivos->guardar($request->file('archivos'), $turno->id, 'turno');
        $this->records->log('TURNOS', $turno->id, $turno->nro_doc, $turno->ESTADO);

        return redirect()->route('autorizaciones.turnos')->with('success', 'Turno cargado, pendiente de confirmación.');
    }

    public function finalizar($id)
    {
        $turno = Turno::findOrFail($id);
        $turno->update(['ESTADO' => 'FINALIZADO']);

        $this->records->log('TURNOS', $turno->id, $turno->nro_doc, $turno->ESTADO);

        return back()->with('success', 'Turno finalizado.');
    }
}
