<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prospecto extends Model
{
    protected $connection = 'landlord';
    protected $table      = 'prospectos';

    public const ESTADOS = ['sin_contactar', 'contactado', 'en_conversacion', 'rebotado', 'descartado', 'convertido'];

    protected $fillable = [
        'fuente_id', 'fuente', 'nombre', 'provincia', 'localidad', 'telefono', 'email', 'web',
        'prioridad', 'motivo', 'estado', 'notas', 'contactado_at',
    ];

    protected $casts = [
        'contactado_at' => 'datetime',
    ];
}
