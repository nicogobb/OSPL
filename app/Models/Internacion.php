<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Internacion extends Model
{
    public $timestamps = false;

    protected $table = 'internaciones';
    protected $primaryKey = 'ID';

    protected $fillable = ['NRO_DOC', 'PRESTACION', 'OBSERVACIONES'];

    public function afiliado()
    {
        return $this->belongsTo(Afiliado::class, 'NRO_DOC', 'NRO_DOC');
    }
}
