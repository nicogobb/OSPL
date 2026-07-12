<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autorizacion extends Model
{
    public $timestamps = false;

    protected $table = 'autorizaciones';
    protected $primaryKey = 'ID_DOCUMENTO';

    protected $fillable = [
        'TITULO', 'DESCRIPCION', 'NRO_DOC', 'FECHA_CARGA', 'FECHA_ORDEN',
        'FECHA_VENCIMIENTO', 'TIPO_GESTION', 'FECHA_AUTORIZADO', 'AUDITOR',
        'INICIALES', 'ESTADO', 'USER_ID', 'USERNAME', 'ORIGEN', 'DESTINO',
        'PRESTADOR', 'IMPRESO', 'DIAGNOSTICO', 'PROFESIONAL', 'MOTIVO_RECHAZO',
        'USER_RECHAZO', 'ESPECIFICACION', 'ESPECIFICACION_PREST', 'OBSERVACIONES', 'URGENTE',
    ];

    public function afiliado()
    {
        return $this->belongsTo(Afiliado::class, 'NRO_DOC', 'NRO_DOC');
    }

    public function scopePendientes($query)
    {
        return $query->where('ESTADO', 'pendiente');
    }

    public function scopeAutorizadas($query)
    {
        // FINALIZADO es el estado real de "autorizada" en esta app (ver CLAUDE.md — el legacy
        // autoaprueba al cargar). AUTORIZADO es un alias minoritario que también aparece en la BD.
        return $query->whereIn('ESTADO', ['FINALIZADO', 'AUTORIZADO']);
    }
}
