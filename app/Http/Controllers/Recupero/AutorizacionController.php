<?php

namespace App\Http\Controllers\Recupero;

use App\Http\Controllers\Controller;
use App\Models\Autorizacion;
use App\Services\RecordService;
use Illuminate\Http\Request;

class AutorizacionController extends Controller
{
    public function __construct(private RecordService $records) {}

    public function invalidar(Request $request, $id)
    {
        $autorizacion = Autorizacion::findOrFail($id);
        $autorizacion->update([
            'ESTADO'         => 'INVALIDADA',
            'MOTIVO_RECHAZO' => $request->motivo,
            'USER_RECHAZO'   => auth()->user()->username,
        ]);
        $this->records->log('AUTORIZACIONES', $autorizacion->ID_DOCUMENTO, $autorizacion->NRO_DOC, $autorizacion->ESTADO);
        return back()->with('success', 'Autorización invalidada.');
    }
}
