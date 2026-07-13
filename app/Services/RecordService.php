<?php

namespace App\Services;

use App\Models\Record;
use Illuminate\Support\Facades\Auth;

class RecordService
{
    public function log(string $tipoOrden, int|string $idOrden, string $nroDoc, string $estado): Record
    {
        $user = Auth::user();

        return Record::create([
            'TIPO_ORDEN'   => $tipoOrden,
            'ID_ORDEN'     => (string) $idOrden,
            'NRO_DOC'      => $nroDoc,
            'FECHA_ESTADO' => now()->format('d/m/Y'),
            'ESTADO'       => $estado,
            'USERNAME'     => $user?->username ?? '',
            'USER_ID'      => (string) ($user?->id ?? ''),
        ]);
    }
}
