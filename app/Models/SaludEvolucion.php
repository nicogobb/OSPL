<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaludEvolucion extends Model
{
    public $timestamps = false;

    protected $table = 'salud_evolucion';
    protected $primaryKey = 'id_documento';

    protected $fillable = ['titulo', 'descripcion', 'NRO_DOC', 'USER_ID', 'FECHA_CARGA'];
}
