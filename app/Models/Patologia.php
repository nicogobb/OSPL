<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patologia extends Model
{
    public $timestamps = false;

    protected $table = 'patologias';

    protected $fillable = [
        'fecha_nacimiento', 'sexo', 'edad', 'localidad', 'provincia',
        'fecha_cronicidad', 'patologia', 'medicamentos', 'presentacion', 'fecha_receta',
    ];
}
