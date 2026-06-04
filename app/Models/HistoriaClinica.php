<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriaClinica extends Model
{
    public $timestamps = false;

    protected $table = 'historia_clinica';
    protected $primaryKey = 'ID';

    protected $fillable = ['NRO_DOC', 'OBSERVACIONES', 'FECHA_CARGA', 'USER_ID'];
}
