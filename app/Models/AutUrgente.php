<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutUrgente extends Model
{
    public $timestamps = false;

    protected $table = 'aut_urgentes';
    protected $primaryKey = 'ID_DOCUMENTO';

    protected $fillable = [
        'TITULO', 'DESCRIPCION', 'NRO_DOC', 'APELLIDO_NOMBRE', 'FECHA_CARGA',
        'FECHA_ORDEN', 'FECHA_VENCIMIENTO', 'TIPO_GESTION', 'FECHA_AUTORIZADO',
        'AUDITOR', 'INICIALES', 'ESTADO', 'USER_ID', 'USERNAME', 'ORIGEN',
        'DESTINO', 'PRESTADOR', 'IMPRESO', 'DIAGNOSTICO', 'PROFESIONAL',
        'MOTIVO_RECHAZO', 'USER_RECHAZO', 'ESPECIFICACION', 'ESPECIFICACION_PREST',
        'OBSERVACIONES', 'URGENTE',
    ];
}
