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
        $base = config('tenancy.base_domain', 'saludar.com.ar');
        return "https://{$this->slug}.{$base}";
    }
}
