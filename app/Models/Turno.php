<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    public $timestamps = false;

    protected $table = 'turnos';

    protected $fillable = [
        'nro_doc', 'practica', 'profesional', 'dia', 'hora',
        'username', 'user_id', 'descripcion', 'email', 'ESTADO', 'FECHA_CARGA',
    ];
}
