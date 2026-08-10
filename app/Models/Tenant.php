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

    // Tenants con convenio ACTIVO con este tenant (en cualquiera de los dos sentidos del par).
    // Usado para armar el <select> de "Derivar a convenio" en autorizaciones.
    public function tenantsConveniados()
    {
        $ids = Convenio::where('activo', true)
            ->where(fn ($q) => $q->where('tenant_a_id', $this->id)->orWhere('tenant_b_id', $this->id))
            ->get()
            ->map(fn (Convenio $c) => $c->tenant_a_id === $this->id ? $c->tenant_b_id : $c->tenant_a_id);

        return self::whereIn('id', $ids)->where('is_active', true)->orderBy('name')->get();
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    // Al día = tiene suscripción activa y no vencida. Puramente informativo hoy (no bloquea
    // nada); pensado como el punto único al que engancharía una futura restricción de acceso.
    public function estaAlDia(): bool
    {
        return $this->subscription?->status === 'activa' && !$this->subscription->estaVencida();
    }
}
