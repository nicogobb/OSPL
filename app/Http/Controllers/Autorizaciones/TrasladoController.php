<?php

namespace App\Http\Controllers\Autorizaciones;

use App\Http\Controllers\Controller;
use App\Models\Traslado;
use App\Models\Afiliado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrasladoController extends Controller
{
    public function index()
    {
        $traslados = Traslado::latest('ID')->paginate(30);
        return view('autorizaciones.traslados.index', compact('traslados'));
    }

    public function create()
    {
        return view('autorizaciones.traslados.create');
    }

    public function store(Request $request)
    {
        $afiliado = Afiliado::where('NRO_DOC', $request->NRO_DOC)->first();
        if ($afiliado && $afiliado->isBaja()) {
            return back()->withInput()
                ->with('error', "El afiliado {$afiliado->APELLIDO_NOMBRE} está dado de baja. No se pueden cargar traslados.");
        }

        $user = Auth::user();
        Traslado::create(array_merge($request->except('_token'), [
            'USER_ID' => $user->id,
            'USERNAME' => $user->username,
            'INICIALES' => $user->INICIALES,
            'ESTADO' => 'pendiente',
            'FECHA_ORDEN' => now()->format('d/m/Y'),
        ]));
        return redirect()->route('autorizaciones.traslados')->with('success', 'Traslado cargado.');
    }
}
