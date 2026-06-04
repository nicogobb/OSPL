<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Traslado extends Model
{
    public $timestamps = false;

    protected $table = 'traslados';
    protected $primaryKey = 'ID';

    protected $fillable = [
        'tamanio', 'tipo', 'nombre_archivo', 'EMPRESA_SOLICITANTE', 'SOLICITANTE',
        'OBRA_SOCIAL', 'APEYNOM', 'NRO_DOC', 'PISO', 'HABITACION', 'CAMA',
        'TIPO_AMBULANCIA', 'MOTIVO_TRASLADO', 'DIAGNOSTICO', 'CON_ESPERA',
        'CON_RETORNO', 'CAMILLA', 'DESDE', 'DESDE_LOCALIDAD', 'HASTA',
        'HASTA_LOCALIDAD', 'FECHA_TRASLADO', 'HORA_DESTINO', 'MEDICO_SOLICITANTE',
        'MEDICO_RECEPTOR', 'OBSERVACIONES', 'FECHA_ORDEN', 'USER_ID', 'USERNAME',
        'ESTADO', 'FECHA_AUTORIZADO', 'AUDITOR', 'INICIALES', 'ESPECIFICAR_AMB', 'MOTIVO_RECHAZO',
    ];
}
