<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $connection = 'landlord';
    protected $table      = 'tenants';

    protected $fillable = [
        'name', 'slug', 'database', 'config', 'is_active',
    ];

    protected $casts = [
        'config'    => 'array',
        'is_active' => 'boolean',
    ];

    // Leer una clave del JSON de configuración del tenant
    public function config(string $key, mixed $default = null): mixed
    {
        return data_get($this->config ?? [], $key, $default);
    }

    // Nombre corto para mostrar en la UI (ej: "OSPL")
    public function shortName(): string
    {
        return $this->config('branding.short_name') ?: strtoupper($this->slug);
    }

    // URL pública principal del tenant
    public function url(): string
    {
        return "https://{$this->slug}." . config('tenancy.base_domain');
    }

    // Destino interno por defecto de una autorización (bandeja propia del tenant, no un mail externo)
    public function defaultDestino(): string
    {
        return $this->config('mail.default_destino') ?: 'DEPARTAMENTO_MEDICO';
    }

    // Lista de destinos disponibles para el <select> de "Destino" en autorizaciones:
    // el destino interno + las claves configuradas en mail.routing (destinos externos del tenant)
    public function destinos(): array
    {
        $externos = array_keys($this->config('mail.routing', []));
        return array_values(array_unique(array_merge([$this->defaultDestino()], $externos)));
    }
}
