<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Derivacion extends Model
{
    protected $connection = 'tenant';
    protected $table      = 'derivaciones';

    protected $fillable = [
        'autorizacion_id', 'tenant_destino_id', 'tenant_destino_nombre', 'observaciones', 'derivado_por',
    ];
}
