<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\AutUrgente;
use App\Models\Afiliado;
use App\Models\Prestacion;
use App\Services\ArchivoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutUrgenteController extends Controller
{
    public function __construct(private ArchivoService $archivos) {}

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
        $urgente->update([
            'ESTADO' => 'rechazada',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO' => auth()->user()->username,
        ]);
        return back()->with('success', 'Autorización rechazada.');
    }
}
