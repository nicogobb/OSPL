<?php

namespace App\Http\Controllers\Liquidaciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PadronController extends Controller
{
    // Busca un DNI en padron_historico, tabla local ya normalizada por el comando
    // `padron:sincronizar` (ver app/Console/Commands/SincronizarPadron.php) — reemplaza al
    // legacy consulta.php, que pegaba en vivo contra una DB externa con una tabla por mes.
    public function buscar(Request $request)
    {
        $dni = trim((string) $request->get('dni', ''));
        $resultados = collect();

        if ($dni !== '') {
            $resultados = DB::table('padron_historico')
                ->where('NRO_DOC', $dni)
                ->orderBy('PERIODO')
                ->get();
        }

        return view('liquidaciones.padron.index', compact('resultados', 'dni'));
    }
}
