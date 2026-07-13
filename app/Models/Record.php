<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    public $timestamps = false;

    protected $table = 'records';
    protected $primaryKey = 'ID';

    protected $fillable = [
        'TIPO_ORDEN', 'ID_ORDEN', 'NRO_DOC', 'FECHA_ESTADO', 'ESTADO', 'USERNAME', 'USER_ID',
    ];
}
