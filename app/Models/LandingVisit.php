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

    // Heurística para distinguir escaneo automático de seguridad de mail (Microsoft Safe Links,
    // Proofpoint, Google Workspace, etc. — abren el link antes de que la persona lo vea, para
    // chequear que no sea malicioso) de una visita humana real. La señal más confiable: un Chrome
    // con build Y patch en cero ("Chrome/113.0.0.0") — un browser real nunca reporta eso, siempre
    // trae un build number real (ej. "113.0.5672.127"). Es la plantilla que usan estas herramientas
    // de escaneo cuando simulan un browser genérico. No es infalible (un escaneo con user-agent más
    // prolijo puede pasar sin marca), pero no da falsos positivos: ningún Chrome de verdad matchea.
    public function pareceEscaneoAutomatico(): bool
    {
        return (bool) preg_match('/Chrome\/\d+\.0\.0\.0\b/', $this->user_agent ?? '');
    }
}
