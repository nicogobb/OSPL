<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profesional extends Model
{
    public $timestamps = false;

    protected $table = 'profesionales';
    protected $primaryKey = 'ID';

    protected $fillable = ['NOMBRE'];
}
