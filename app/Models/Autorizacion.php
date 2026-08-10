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
        return $query->where('ESTADO', 'PENDIENTE');
    }

    public function scopeAutorizadas($query)
    {
        // FINALIZADO es el estado real de "autorizada" en esta app. AUTORIZADO es un alias
        // minoritario que también aparece en la BD (datos legacy de antes del paso de auditoría).
        return $query->whereIn('ESTADO', ['FINALIZADO', 'AUTORIZADO']);
    }
}
