<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestador extends Model
{
    public $timestamps = false;

    protected $table = 'prestadores';
    protected $primaryKey = 'ID';

    protected $fillable = ['NOMBRE', 'DIRECCION', 'LOCALIDAD', 'TELEFONO'];
}
