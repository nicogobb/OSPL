<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestacion extends Model
{
    public $timestamps = false;

    protected $table = 'prestaciones';
    protected $primaryKey = 'ID';

    protected $fillable = ['CODIGO', 'DETALLE'];
}
