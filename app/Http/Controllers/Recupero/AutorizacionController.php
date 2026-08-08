<?php

namespace App\Http\Controllers\Recupero;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;
use App\Services\AutorizacionInvalidationService;
use Illuminate\Http\Request;

class AutorizacionController extends Controller
{
    public function __construct(private AutorizacionInvalidationService $invalidacion) {}

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);

        if (!$this->invalidacion->invalidar($autorizacion, $request->motivo)) {
            return back()->with('error', 'Esta autorización ya fue invalidada/rechazada previamente.');
        }

        return back()->with('success', 'Autorización invalidada.');
    }
}
