<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Models\Traslado;
use App\Models\Afiliado;
use App\Services\ArchivoService;
use App\Services\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrasladoController extends Controller
{
    public function __construct(private ArchivoService $archivos, private RecordService $records) {}

    public function index()
    {
        $traslados = Traslado::latest('ID')->get();
        return view('autorizaciones.traslados.index', compact('traslados'));
    }

    public function create()
    {
        return view('autorizaciones.traslados.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NRO_DOC'     => 'required|string',
            'APEYNOM'     => 'required|string',
            'archivos'    => 'required|array|min:1',
            'archivos.*'  => 'file|max:20480',
        ], [
            'archivos.required' => 'Adjuntá al menos un archivo para cargar el traslado.',
        ]);

        $afiliado = Afiliado::where('NRO_DOC', $request->NRO_DOC)->first();
        if ($afiliado && $afiliado->isBaja()) {
            return back()->withInput()
                ->with('error', "El afiliado {$afiliado->APELLIDO_NOMBRE} está dado de baja. No se pueden cargar traslados.");
        }

        $user     = Auth::user();
        $tenant   = app('tenancy')->current();
        $archivos = $request->file('archivos', []);

        // Defaults para las columnas NOT NULL sin default en la BD legacy — el form ya las
        // manda todas, pero no hay que depender de eso (ej. envíos por API con payload mínimo).
        $defaults = [
            'PISO' => '', 'HABITACION' => '', 'CAMA' => '',
            'DESDE' => '', 'DESDE_LOCALIDAD' => '', 'HASTA' => '', 'HASTA_LOCALIDAD' => '',
            'FECHA_TRASLADO' => '', 'HORA_DESTINO' => '',
            'TIPO_AMBULANCIA' => '', 'ESPECIFICAR_AMB' => '',
            'MOTIVO_TRASLADO' => '', 'DIAGNOSTICO' => '',
            'CAMILLA' => 'NO', 'CON_ESPERA' => 'NO', 'CON_RETORNO' => 'NO',
            'MEDICO_SOLICITANTE' => '', 'MEDICO_RECEPTOR' => '', 'OBSERVACIONES' => '',
            'OBRA_SOCIAL' => $tenant?->shortName() ?? '',
        ];

        // Cualquier campo opcional que el usuario deje vacío en el form llega acá como null
        // (el middleware ConvertEmptyStringsToNull lo convierte), lo cual pisaría los defaults
        // de arriba y rompería contra columnas legacy NOT NULL — se normaliza null -> ''.
        $datos = collect($request->except('_token', 'archivos'))
            ->map(fn ($v) => $v ?? '')
            ->all();

        // Igual que el legacy: el traslado queda autoaprobado al cargarlo junto con su adjunto,
        // sin un paso de auditoría posterior.
        $traslado = Traslado::create(array_merge($defaults, $datos, [
            'EMPRESA_SOLICITANTE' => $tenant?->name ?? '',
            'SOLICITANTE'         => $request->SOLICITANTE ?? '',
            'USER_ID'             => (string) $user->id,
            'USERNAME'            => $user->username,
            'INICIALES'           => $user->INICIALES,
            'ESTADO'              => 'AUTORIZADO',
            'FECHA_ORDEN'         => now()->format('Y-m-d H:i:s'),
            'FECHA_AUTORIZADO'    => now()->format('Y-m-d'),
            'AUDITOR'             => $user->APEYNOM,
            'MOTIVO_RECHAZO'      => '',
            'tamanio'             => collect($archivos)->sum(fn($a) => $a->getSize()),
            'tipo'                => 'TRASLADO',
            'nombre_archivo'      => collect($archivos)->map(fn($a) => $a->getClientOriginalName())->implode(', '),
        ]));

        $this->archivos->guardar($archivos, $traslado->ID, 'traslado');
        $this->records->log('TRASLADOS', $traslado->ID, $traslado->NRO_DOC, $traslado->ESTADO);

        return redirect()->route('autorizaciones.traslados')->with('success', 'Traslado cargado y autorizado.');
    }

    public function show($id)
    {
        $traslado = Traslado::findOrFail($id);
        $archivos = $this->archivos->listar($id, 'traslado');
        return view('autorizaciones.traslados.show', compact('traslado', 'archivos'));
    }
}
