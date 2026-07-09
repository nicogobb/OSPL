<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Afiliado extends Model
{
    public $timestamps = false;
    public $incrementing = false;

    protected $table = 'afiliados';
    protected $primaryKey = 'NRO_DOC';
    protected $keyType = 'string';

    protected $fillable = [
        'SEXO', 'NRO_DOC', 'APELLIDO_NOMBRE', 'CUIL', 'CUIL_TITULAR',
        'PARENTESCO', 'DEPARTAMENTO', 'DOMICILIO', 'TELEFONO', 'CELULAR',
        'CELULAR2', 'TS_BEGIN', 'FECHA_NACIMIENTO', 'FECHA_EDICION',
        'EMAIL', 'ESTADO_CIVIL', 'NACIONALIDAD', 'PROVINCIA',
        'FECHA_ALTA', 'PRESTACION',
    ];

    public function autorizaciones()
    {
        return $this->hasMany(Autorizacion::class, 'NRO_DOC', 'NRO_DOC');
    }

    public function historiaClinica()
    {
        return $this->hasMany(HistoriaClinica::class, 'NRO_DOC', 'NRO_DOC');
    }

    public function scopeBuscar($query, string $termino)
    {
        // Búsqueda por DNI/CUIL: usa el índice NRO_DOC (PK) directamente
        if (is_numeric($termino)) {
            return $query->where('NRO_DOC', 'like', "{$termino}%")
                         ->orWhere('CUIL', 'like', "{$termino}%");
        }

        // Búsqueda por nombre: usa el índice FULLTEXT en vez de LIKE '%..%'
        return $query->whereRaw('MATCH(APELLIDO_NOMBRE) AGAINST(? IN BOOLEAN MODE)', ["+{$termino}*"]);
    }
}
