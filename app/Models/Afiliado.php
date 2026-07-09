<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Afiliado extends Model
{
    public $timestamps = false;

    // La PK es ahora el id auto-increment; NRO_DOC queda como UNIQUE KEY
    protected $table = 'afiliados';

    protected $fillable = [
        'SEXO', 'NRO_DOC', 'APELLIDO_NOMBRE', 'CUIL', 'CUIL_TITULAR',
        'PARENTESCO', 'DEPARTAMENTO', 'DOMICILIO', 'TELEFONO', 'CELULAR',
        'CELULAR2', 'TS_BEGIN', 'FECHA_NACIMIENTO', 'FECHA_EDICION',
        'EMAIL', 'ESTADO_CIVIL', 'NACIONALIDAD', 'PROVINCIA',
        'FECHA_ALTA', 'PRESTACION', 'ESTADO',
    ];

    public function autorizaciones()
    {
        return $this->hasMany(Autorizacion::class, 'NRO_DOC', 'NRO_DOC');
    }

    public function historiaClinica()
    {
        return $this->hasMany(HistoriaClinica::class, 'NRO_DOC', 'NRO_DOC');
    }

    public function isActivo(): bool
    {
        return $this->ESTADO === 'ACTIVO';
    }

    public function isBaja(): bool
    {
        return $this->ESTADO === 'BAJA';
    }

    public function scopeActivos($query)
    {
        return $query->where('ESTADO', 'ACTIVO');
    }

    public function scopeBuscar($query, string $termino)
    {
        if (is_numeric($termino)) {
            return $query->where('NRO_DOC', 'like', "{$termino}%")
                         ->orWhere('CUIL', 'like', "{$termino}%");
        }

        return $query->whereRaw('MATCH(APELLIDO_NOMBRE) AGAINST(? IN BOOLEAN MODE)', ["+{$termino}*"]);
    }
}
