<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicacion extends Model
{
    public $timestamps = false;

    protected $table = 'medicacion';
    protected $primaryKey = 'ID';

    protected $fillable = ['NRO_DOC', 'FECHA_ORDEN', 'LOCALIDAD', 'ESTADO', 'FECHA_CARGA', 'FECHA_AUTORIZADO'];

    public function afiliado()
    {
        return $this->belongsTo(Afiliado::class, 'NRO_DOC', 'NRO_DOC');
    }
}
