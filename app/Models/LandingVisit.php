<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingVisit extends Model
{
    protected $connection = 'landlord';
    protected $table      = 'landing_visits';

    protected $fillable = [
        'prospecto_id', 'path', 'ip', 'referer', 'user_agent',
    ];

    public function prospecto()
    {
        return $this->belongsTo(Prospecto::class);
    }
}
